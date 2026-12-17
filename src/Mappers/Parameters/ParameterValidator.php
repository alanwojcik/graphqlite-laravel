<?php


namespace TheCodingMachine\GraphQLite\Laravel\Mappers\Parameters;


use GraphQL\Type\Definition\InputType;
use GraphQL\Type\Definition\ResolveInfo;
use GraphQL\Type\Definition\Type;
use Illuminate\Validation\Factory as ValidationFactory;
use TheCodingMachine\GraphQLite\Exceptions\GraphQLAggregateException;
use TheCodingMachine\GraphQLite\Laravel\Exceptions\ValidateException;
use TheCodingMachine\GraphQLite\Parameters\InputTypeParameterInterface;
use TheCodingMachine\GraphQLite\Parameters\ParameterInterface;
use TheCodingMachine\GraphQLite\Undefined;
use function array_combine;
use function array_keys;
use function enum_exists;
use function implode;

class ParameterValidator implements InputTypeParameterInterface
{
    /**
     * @var InputTypeParameterInterface
     */
    private $parameter;
    /**
     * @var string|list<string>
     */
    private $rules;
    /**
     * @var ValidationFactory
     */
    private $validationFactory;
    /**
     * @var string
     */
    private $parameterName;

    public function __construct(InputTypeParameterInterface $parameter, string $parameterName, string|array $rules, ValidationFactory $validationFactory)
    {
        $this->parameter = $parameter;
        $this->rules = $rules;
        $this->validationFactory = $validationFactory;
        $this->parameterName = $parameterName;
    }


    /**
     * @param array<string, mixed> $args
     */
    public function resolve(?object $source, array $args, mixed $context, ResolveInfo $info): mixed
    {
        $value = $this->parameter->resolve($source, $args, $context, $info);

        // An omitted argument (Undefined, GraphQLite 8.5+) must look absent to rules like "sometimes".
        $data = enum_exists(Undefined::class) && $value === Undefined::VALUE ? [] : [$this->parameterName => $value];
        $validator = $this->validationFactory->make($data, [$this->parameterName => $this->rules]);

        if ($validator->fails()) {
            $errorMessages = [];
            foreach ($validator->errors()->toArray() as $field => $errors) {
                foreach ($errors as $error) {
                    $errorMessages[] = ValidateException::create($error, $field);
                }
            }
            GraphQLAggregateException::throwExceptions($errorMessages);
        }

        return $value;
    }

    public function getType(): InputType&Type
    {
        return $this->parameter->getType();
    }

    public function hasDefaultValue(): bool
    {
        return $this->parameter->hasDefaultValue();
    }

    public function getDefaultValue(): mixed
    {
        return $this->parameter->getDefaultValue();
    }

    public function getName(): string
    {
        return $this->parameter->getName();
    }

    public function getDescription(): string
    {
        return $this->parameter->getDescription();
    }
}
