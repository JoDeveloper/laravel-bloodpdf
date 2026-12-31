<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1973 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l6 = 0;
$l7 = 0;
$l8 = 0;
do {
$t0 = (($l4 & 65535) > 63);
if ($t0) { break 1; }
$t1 = __loadI64($l0 + 456);
$t2 = !__ltu64(($l5 & 65535), $t1);
if ($t2) { break 1; }
$t3 = __loadI32($l0 + 448);
$t4 = __loadI64((($t3 + ((($l5 & 65535) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$s0 = (((__shru64($t4, ($l4 & 65535))) & 0xFFFFFFFF)) & 1;
return $s0;
} while (false);
$l6 = 0;
do {
$t5 = __loadI6432U($l0 + 672);
$l7 = $t5;
$t6 = ($l7 === 0);
if ($t6) { break 1; }
$t7 = __ltu64($l2, $l3);
if ($t7) { break 1; }
$l8 = __add64($l7, 4);
$t8 = __ltu64($l3, $l8);
if ($t8) { break 1; }
$t9 = F724::run($l1, $l2, __add64($l7, 2));
$t10 = (($l4 & 65535) >= ($t9 & 65535));
if ($t10) { break 1; }
$l8 = __add64($l8, (($l4 & 65535) << (2 & 63)));
$t11 = __ltu64($l3, (__add64($l8, 4)));
if ($t11) { break 1; }
$t12 = F723::run($l1, $l2, $l8);
$t13 = F739::run($l1, $l2, __add64($t12, $l7), $l3, $l5);
$l6 = (int)((($t13 & 255) !== 0));
} while (false);
return $l6;
}
}
