<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F344 {
public static function run($l0, $l1) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
do {
$t0 = __loadI64($l1 + 16);
$l2 = $t0;
$t1 = __loadI64($l1 + 8);
$l3 = (($l2 < -6917529027641081856)) ? ((__shru64($l2, 56)) & 31) : $t1;
$t2 = ($l3 !== 0);
if ($t2) { break 1; }
$s0 = 1;
return $s0;
} while (false);
do {
$t3 = __loadI64($l0 + 16);
$l4 = $t3;
$t4 = __loadI64($l0 + 8);
$l5 = (($l4 < -6917529027641081856)) ? ((__shru64($l4, 56)) & 31) : $t4;
$t5 = !__ltu64($l5, $l3);
if ($t5) { break 1; }
$s0 = 0;
return $s0;
} while (false);
$t6 = __loadI32($l1);
$l1 = (($l2 < -6917529027641081856)) ? $l1 : $t6;
$t7 = __loadI32($l0);
$l0 = (($l4 < -6917529027641081856)) ? $l0 : $t7;
do {
$t8 = ($l3 !== $l5);
if ($t8) { break 1; }
$t9 = F21::run($l0, $l1, ($l3 & 0xFFFFFFFF));
$s0 = (int)(($t9 === 0));
return $s0;
} while (false);
$t10 = F2577::run($l0, $l5, $l1, $l3);
return (int)(__ltu64($t10, $l5));
}
}
