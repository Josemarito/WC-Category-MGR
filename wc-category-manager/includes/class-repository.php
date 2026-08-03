<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Repository de categorías WooCommerce.
 *
 * Centraliza todas las operaciones sobre la taxonomía product_cat.
 */
class JTC_WCCC_Repository {

	/**
	 * Taxonomía utilizada.
	 */
	private const TAXONOMY = 'product_cat';

	/**
	 * Devuelve todas las categorías con información auxiliar.
	 *
	 * @return array
	 */
	public function rows() {

		$terms = get_terms(
			array(
				'taxonomy'   => self::TAXONOMY,
				'hide_empty' => false,
				'orderby'    => 'name',
				'order'      => 'ASC',
			)
		);

		if ( is_wp_error( $terms ) ) {
			return array();
		}

		$out = array();
		$map = array();

		foreach ( $terms as $term ) {

			$item = (object) array(
				'term_id'       => (int) $term->term_id,
				'parent'        => (int) $term->parent,
				'name'          => $term->name,
				'slug'          => $term->slug,
				'description'   => $term->description,
				'count'         => (int) $term->count,
				'real_products' => (int) $term->count,
				'has_children'  => false,
			);

			$out[] = $item;
			$map[ $item->term_id ] = $item;
		}

		foreach ( $out as $row ) {
			if (
				$row->parent > 0 &&
				isset( $map[ $row->parent ] )
			) {
				$map[ $row->parent ]->has_children = true;
			}
		}

		return $out;
	}

	/**
	 * Obtiene una categoría.
	 *
	 * @param int $term_id ID.
	 * @return WP_Term|null
	 */
	public function get( $term_id ) {

		$term = get_term(
			(int) $term_id,
			self::TAXONOMY
		);

		if (
			! $term ||
			is_wp_error( $term )
		) {
			return null;
		}

		return $term;
	}

	/**
	 * Comprueba si existe.
	 *
	 * @param int $term_id ID.
	 * @return bool
	 */
	public function exists( $term_id ) {

		return null !== $this->get( $term_id );
	}

	/**
	 * Devuelve el padre.
	 *
	 * @param int $term_id ID.
	 * @return WP_Term|null
	 */
	public function parent( $term_id ) {

		$term = $this->get( $term_id );

		if (
			! $term ||
			empty( $term->parent )
		) {
			return null;
		}

		return $this->get( $term->parent );
	}

	/**
	 * Devuelve hijos directos.
	 *
	 * @param int $term_id ID.
	 * @return array
	 */
	public function children( $term_id ) {

		$children = get_terms(
			array(
				'taxonomy'   => self::TAXONOMY,
				'hide_empty' => false,
				'parent'     => (int) $term_id,
				'orderby'    => 'name',
				'order'      => 'ASC',
			)
		);

		if ( is_wp_error( $children ) ) {
			return array();
		}

		return $children;
	}

	/**
	 * Devuelve todos los ancestros.
	 *
	 * @param int $term_id ID categoría.
	 * @return array
	 */
	public function ancestors( $term_id ) {

		$ids = get_ancestors(
			(int) $term_id,
			self::TAXONOMY,
			'taxonomy'
		);

		$terms = array();

		foreach ( $ids as $id ) {

			$term = $this->get( $id );

			if ( $term ) {
				$terms[] = $term;
			}
		}

		return $terms;
	}

	/**
	 * Número de hijos directos.
	 *
	 * @param int $term_id ID.
	 * @return int
	 */
	public function childCount( $term_id ) {

		return count(
			$this->children( $term_id )
		);
	}

	/**
	 * Número real de productos.
	 *
	 * @param int $term_id ID.
	 * @return int
	 */
	public function realCount( $term_id ) {

		$term = $this->get( $term_id );

		if ( ! $term ) {
			return 0;
		}

		return (int) $term->count;
	}

	/**
	 * Crea una categoría.
	 *
	 * @param string $name Nombre.
	 * @param int    $parent Padre.
	 * @return int|WP_Error
	 */
	public function createTerm( $name, $parent = 0 ) {

		$result = wp_insert_term(
			sanitize_text_field( $name ),
			self::TAXONOMY,
			array(
				'parent' => (int) $parent,
			)
		);

		if ( is_wp_error( $result ) ) {
			return $result;
		}

		do_action(
			'jtc_wccc_term_created',
			$result['term_id']
		);

		return (int) $result['term_id'];
	}

	/**
	 * Renombra una categoría.
	 *
	 * @param int    $term_id ID.
	 * @param string $name Nuevo nombre.
	 * @return bool|WP_Error
	 */
	public function renameTerm( $term_id, $name ) {

		$result = wp_update_term(
			(int) $term_id,
			self::TAXONOMY,
			array(
				'name' => sanitize_text_field( $name ),
			)
		);

		if ( is_wp_error( $result ) ) {
			return $result;
		}

		do_action(
			'jtc_wccc_term_renamed',
			$term_id
		);

		return true;
	}

	/**
	 * Comprueba si un término es descendiente de otro.
	 *
	 * @param int $parent Padre.
	 * @param int $child Hijo.
	 * @return bool
	 */
	public function isDescendant( $parent, $child ) {

		$ancestors = get_ancestors(
			(int) $child,
			self::TAXONOMY,
			'taxonomy'
		);

		return in_array(
			(int) $parent,
			$ancestors,
			true
		);
	}

	/**
	 * Mueve una categoría.
	 *
	 * @param int $term_id ID.
	 * @param int $new_parent Nuevo padre.
	 * @return bool|WP_Error
	 */
	public function moveTerm( $term_id, $new_parent ) {

		if (
			(int) $term_id === (int) $new_parent
		) {
			return new WP_Error(
				'invalid_parent',
				'Category cannot be its own parent.'
			);
		}

		if (
			$this->isDescendant(
				$term_id,
				$new_parent
			)
		) {
			return new WP_Error(
				'circular_tree',
				'Circular hierarchy detected.'
			);
		}

		$result = wp_update_term(
			(int) $term_id,
			self::TAXONOMY,
			array(
				'parent' => (int) $new_parent,
			)
		);

		if ( is_wp_error( $result ) ) {
			return $result;
		}

		do_action(
			'jtc_wccc_term_moved',
			$term_id,
			$new_parent
		);

		return true;
	}

	/**
	 * Elimina una categoría.
	 *
	 * @param int $term_id ID.
	 * @return bool
	 */
	public function deleteTerm( $term_id ) {

		$result = wp_delete_term(
			(int) $term_id,
			self::TAXONOMY
		);

		if ( is_wp_error( $result ) || ! $result ) {
			return false;
		}

		do_action(
			'jtc_wccc_term_deleted',
			$term_id
		);

		return true;
	}

	/**
	 * Fuerza el recálculo de contadores.
	 *
	 * @return void
	 */
	public function recount() {

		$terms = get_terms(
			array(
				'taxonomy'   => self::TAXONOMY,
				'hide_empty' => false,
				'fields'     => 'ids',
			)
		);

		if ( is_wp_error( $terms ) ) {
			return;
		}

		wp_update_term_count_now(
			$terms,
			self::TAXONOMY
		);
	}
}
