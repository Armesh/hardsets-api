<?php
namespace App\Serializers;

//use League\Fractal\Serializer\SerializerAbstract;
use League\Fractal\Serializer\ArraySerializer;
use League\Fractal\Resource\ResourceInterface;

class PlainArraySerializer extends ArraySerializer
{
    public function collection($resourceKey, array $data)
    {
        return ($resourceKey && $resourceKey !== 'data') ? array($resourceKey => $data) : $data;
    }

    public function item($resourceKey, array $data)
    {
        return ($resourceKey && $resourceKey !== 'data') ? array($resourceKey => $data) : $data;
    }

    public function includedData(ResourceInterface $resource, array $data)
    {
        return $data;
    }
}
?>
