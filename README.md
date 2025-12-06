# Reproducer for PHPStan question

I get different results running PHPStan on 8.3 and 8.4.

Docker images provided to help running on both versions of PHP.

## PHP 8.3

No issues reported:

```shell
docker compose run --rm php83 vendor/bin/phpstan analyse --level 9 src
```


## PHP 8.4

1 issue reported:

```shell
docker compose run --rm php84 vendor/bin/phpstan analyse --level 9 src
```

Output:

```
 ------ --------------------------------------------------------------------------------------------------------------------------- 
  Line   Demo.php                                                                                                                   
 ------ --------------------------------------------------------------------------------------------------------------------------- 
  21     Parameter #1 $reflectionClass of function Demo\foo expects ReflectionClass<object>, PHPStan\BetterReflection\Reflection\A  
         dapter\ReflectionClass|PHPStan\BetterReflection\Reflection\Adapter\ReflectionEnum given.                                   
         🪪  argument.type                                                                                                          
         💡  Template type T on class ReflectionClass is not covariant. Learn more: https://phpstan.org/blog/whats-up-with-template  
         -covariant                                                                                                                 
 ------ --------------------------------------------------------------------------------------------------------------------------- 
```

It looks like this is related to [this commit](https://github.com/phpstan/phpstan-src/commit/25ec5eb2db6474f95a0b9dcac1cca8210ea1a021}). 

