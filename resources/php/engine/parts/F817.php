<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F817 {
public static function run($l0, $l1) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$t0 = __loadI32($l0 + 40);
$l2 = $t0;
$t1 = __loadI64($l0 + 48);
$l3 = $t1;
$t2 = __loadI6432U($l0 + 640);
$l4 = $t2;
do {
do {
do {
$t3 = __loadI3216U($l0 + 694);
$t4 = ($t3 === 0);
if ($t4) { break 1; }
$l1 = __add64(($l1 << (2 & 63)), $l4);
$t5 = !__ltu64($l3, (__add64($l1, 4)));
if ($t5) { break 2; }
break 3;
} while (false);
$l1 = __add64(($l1 << (1 & 63)), $l4);
$t6 = __ltu64($l3, (__add64($l1, 2)));
if ($t6) { break 2; }
$t7 = F724::run($l2, $l3, $l1);
$s0 = (($t7 & 65535) << (1 & 31)) & 0xFFFFFFFF;
return $s0;
} while (false);
$t8 = F723::run($l2, $l3, $l1);
$s0 = $t8;
return $s0;
} while (false);
return 0;
}
}
