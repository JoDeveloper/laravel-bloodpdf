<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1222 {
public static function run($l0) {
$l1 = 0.0;
$l1 = __ftrunc($l0);
$l0 = $l0 - $l1;
return (($l0 >= (0.5))) ? ($l1 + (1.0)) : ((($l0 <= (-0.5))) ? ($l1 + (-1.0)) : $l1);
}
}
