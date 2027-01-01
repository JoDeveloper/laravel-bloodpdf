<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F610 {
public static function run($l0, $l1) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l2 = 0;
do {
$t0 = __loadI64($l1 + 264);
$t1 = __loadI32($l0 + 84);
$l3 = $t1;
$t2 = !__ltu64($l3, $t0);
if ($t2) { break 1; }
$t3 = __loadI328U($l0 + 102);
$l4 = $t3;
$t4 = ($l4 > 14);
if ($t4) { break 1; }
$t5 = ((((1 << ($l4 & 31)) & 0xFFFFFFFF) & 16433) === 0);
if ($t5) { break 1; }
$t6 = __loadI32($l1 + 256);
$l1 = ($t6 + (__mul32($l3, 3128))) & 0xFFFFFFFF;
$t7 = __loadI328U($l1 + 3038);
$t8 = $t7;
if ($t8) { break 1; }
$t9 = __loadI328U($l1 + 3087);
$t10 = $t9;
if ($t10) { break 1; }
$t11 = __loadI328U($l1 + 3036);
$t12 = (($t11 & 6) === 2);
if ($t12) { break 1; }
$t13 = F170::run($l1);
$t14 = $t13 & 1;
if ($t14) { break 1; }
$t15 = __loadI64((($l0 + 40) & 0xFFFFFFFF));
$l2 = (int)(($t15 !== 0));
} while (false);
return $l2;
}
}
