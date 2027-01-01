<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2051 {
public static function run($l0) {
$t0 = namespace\__loadF64($l0);
$t1 = namespace\__loadF64($l0 + 8);
$t2 = F907::run($t0, $t1);
$t3 = namespace\__loadF64($l0 + 16);
$t4 = namespace\__loadF64($l0 + 24);
$t5 = F907::run($t3, $t4);
return ($t2 + $t5) * (0.5);
}
}
