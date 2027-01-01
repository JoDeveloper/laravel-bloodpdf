<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1976 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l3 = 0;
$l3 = 4294967295;
do {
do {
$t0 = F153::run($l0);
$t1 = (($t0 & 1) === 0);
if ($t1) { break 1; }
$t2 = __loadI328U($l2 + 3036);
$t3 = (($t2 & 6) === 2);
if ($t3) { break 1; }
do {
$t4 = __loadI328U($l0 + 3035);
$t5 = (($t4 & 28) === 4);
if ($t5) { break 1; }
$t6 = __loadI328U($l2 + 3087);
$t7 = $t6;
if ($t7) { break 2; }
$t8 = __loadI328U($l2 + 3035);
$l2 = (($t8 + 4294967293) & 0xFFFFFFFF) & 255;
$t9 = ($l2 > 6);
if ($t9) { break 1; }
$t10 = (85 >> ($l2 & 31)) & 1;
if ($t10) { break 2; }
} while (false);
$t11 = __loadI328U($l0 + 3059);
$t12 = $t11;
if ($t12) { break 2; }
$t13 = __loadI328U($l0 + 3060);
$t14 = $t13;
if ($t14) { break 2; }
$l3 = $l1;
$t15 = __loadI328U($l0 + 3061);
$t16 = $t15;
if ($t16) { break 1; }
$t17 = __loadI32($l0 + 2988);
$l3 = $t17;
} while (false);
$s0 = $l3;
return $s0;
} while (false);
return $l1;
}
}
