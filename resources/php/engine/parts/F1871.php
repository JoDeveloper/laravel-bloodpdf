<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1871 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l6 = 0;
do {
$t0 = __loadI64($l0 + 504);
$t1 = !__ltu64(($l5 & 65535), $t0);
if ($t1) { break 1; }
$t2 = __loadI32($l0 + 496);
$t3 = __loadI328U((($t2 + ($l5 & 65535)) & 0xFFFFFFFF));
$s0 = $t3;
return $s0;
} while (false);
$l0 = 0;
do {
$t4 = ($l3 === 0);
if ($t4) { break 1; }
$t5 = __ltu64($l2, $l4);
if ($t5) { break 1; }
$t6 = __ltu64($l4, (__add64($l3, 6)));
if ($t6) { break 1; }
$t7 = F259::run($l1, $l2, __add64($l3, 4));
$l6 = $t7;
$t8 = (($l6 & 65535) === 0);
if ($t8) { break 1; }
$t9 = F1868::run($l1, $l2, __add64($l3, ($l6 & 65535)), $l4, $l5);
$l0 = $t9;
} while (false);
return $l0;
}
}
