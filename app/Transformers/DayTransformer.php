<?php namespace App\Transformers;

use League\Fractal;
use League\Fractal\TransformerAbstract;
use League\Fractal\Resource\Collection;
use League\Fractal\Resource\Item;

class DayTransformer extends TransformerAbstract
{
	/**
	 * List of resources possible to include
	 *
	 * @var  array
	 */
	protected $availableIncludes = ['program','exercises'];

	/**
	 * List of resources to automatically include
	 *
	 * @var  array
	 */
	protected $defaultIncludes = [];

	/**
	 * Transform object into a generic array
	 *
	 * @var  object
	 */
	public function transform( \App\Models\Day $resource)
	{
		return $resource -> toArray();
	}

	public function includeProgram( $resource ){
		if( $resource -> program ) return $this->item($resource -> program, new ProgramTransformer);
	}

	public function includeExercises( $resource ){
		if( $resource -> exercises ) return $this->collection($resource -> exercises, new ExerciseTransformer);
	}

}

?>
