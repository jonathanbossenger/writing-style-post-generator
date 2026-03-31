<?php
/**
 * Ability registration functions for Writing Style Post Generator.
 *
 * @package writing-style-post-generator
 */

// Exit if accessed directly.
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Register custom ability categories for the Writing Style Post Generator plugin.
 *
 * @return void
 */
function writing_style_post_generator_register_ability_categories() {
	wp_register_ability_category(
		'writing-style-post-generator',
		array(
			'label'       => __( 'Writing Style Post Generator', 'writing-style-post-generator' ),
			'description' => __( 'Abilities for the Writing Style Post Generator.', 'writing-style-post-generator' ),
		)
	);
}

/**
 * Register a custom ability to generate a post via AI.
 *
 * @return void
 */
function writing_style_post_generator_register_generate_post_ability() {
	wp_register_ability(
		'writing-style-post-generator/generate-post',
		array(
			'label'               => __( 'Generate a post via AI', 'writing-style-post-generator' ),
			'description'         => __( 'Based on a title and prompt, create an AI generated WordPress post.', 'writing-style-post-generator' ),
			'category'            => 'writing-style-post-generator',
			'input_schema'        => array(
				'type'       => 'object',
				'properties' => array(
					'title'  => array(
						'type'        => 'string',
						'description' => 'The title of the post to be generated.',
					),
					'prompt'  => array(
						'type'        => 'string',
						'description' => 'The prompt to guide the post generation.',
					),
				),
			),
			'output_schema'       => array(
				'type'       => 'object',
				'properties' => array(
					'message' => array(
						'type'        => 'string',
						'description' => 'A status message if the post was created successfully or not.',
					),
					'post_id' => array(
						'type'        => 'integer',
						'description' => 'The ID of the newly created post.',
					),
				),
				'required'   => array( 'message' ),
			),
			'execute_callback'    => 'writing_style_post_generator_generate_post',
			'permission_callback' => function () {
				return current_user_can( 'edit_posts' );
			},
			'meta'                => array(
				'show_in_rest' => true,
			),
		)
	);
}

/**
 * Register an ability to generate writing style instructions from existing posts.
 *
 * @return void
 */
function writing_style_post_generator_register_generate_writing_style_ability() {
	wp_register_ability(
		'writing-style-post-generator/generate-writing-style',
		array(
			'label'               => __( 'Generate writing style instructions', 'writing-style-post-generator' ),
			'description'         => __( 'Analyze selected posts and generate a set of writing style instructions based on their content.', 'writing-style-post-generator' ),
			'category'            => 'writing-style-post-generator',
			'input_schema'        => array(
				'type'       => 'object',
				'properties' => array(
					'post_ids' => array(
						'type'        => 'array',
						'description' => 'List of post IDs to analyze for writing style.',
						'items'       => array(
							'type' => 'integer',
						),
					),
				),
				'required'   => array( 'post_ids' ),
			),
			'output_schema'       => array(
				'type'       => 'object',
				'properties' => array(
					'instructions' => array(
						'type'        => 'string',
						'description' => 'The generated writing style instructions.',
					),
				),
				'required'   => array( 'instructions' ),
			),
			'execute_callback'    => 'writing_style_post_generator_generate_writing_style',
			'permission_callback' => function () {
				return current_user_can( 'edit_posts' );
			},
			'meta'                => array(
				'show_in_rest' => true,
			),
		)
	);
}

/**
 * Register an ability to get the saved writing style instructions.
 *
 * @return void
 */
function writing_style_post_generator_register_get_writing_style_ability() {
	wp_register_ability(
		'writing-style-post-generator/get-writing-style',
		array(
			'label'               => __( 'Get writing style instructions', 'writing-style-post-generator' ),
			'description'         => __( 'Retrieve the saved writing style instructions to guide content generation.', 'writing-style-post-generator' ),
			'category'            => 'writing-style-post-generator',
			'output_schema'       => array(
				'type'       => 'object',
				'properties' => array(
					'instructions' => array(
						'type'        => 'string',
						'description' => 'The saved writing style instructions.',
					),
				),
				'required'   => array( 'instructions' ),
			),
			'execute_callback'    => 'writing_style_post_generator_get_writing_style',
			'permission_callback' => function () {
				return current_user_can( 'edit_posts' );
			},
			'meta'                => array(
				'show_in_rest' => true,
			),
		)
	);
}
