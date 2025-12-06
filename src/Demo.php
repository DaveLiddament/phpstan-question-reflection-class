<?php

namespace Demo;

use PHPStan\Reflection\ReflectionProvider;

class Demo {}


/**
 * @param \ReflectionClass<object> $reflectionClass
 */
function foo(\ReflectionClass $reflectionClass): void {}


function bar(ReflectionProvider $reflectionProvider): void {

    $reflection = $reflectionProvider->getClass(Demo::class);
    $nativeReflection = $reflection->getNativeReflection();

    foo($nativeReflection);
}
