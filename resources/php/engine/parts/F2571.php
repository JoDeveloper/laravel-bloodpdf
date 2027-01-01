<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2571 {
public static function run($l0, $l1) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l2 = 0;
$l3 = 0;
$l2 = 0;
do {
$l3 = ($l0 & 0xFFFFFFFF);
$t0 = __loadI64($l3);
$t1 = ($t0 !== 4777280506599853908);
if ($t1) { break 1; }
$t2 = __loadI64($l3 + 8);
$t3 = __loadI64($l3 + 16);
$t4 = __loadI64($l3 + 24);
$l2 = (((int)(($t2 === $l1))) & ((int)(($t3 === 312)))) & ((int)(($t4 === 8)));
} while (false);
return $l2;
}
}
