<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F163 {
public static function run($l0) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l1 = 0;
$l2 = 0;
$l3 = 0;
$l1 = ($__bloodpdfEngineG0 - 16) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l1;
$l2 = 0;
do {
$t0 = __loadI328U($l0);
$t1 = $t0;
if ($t1) { break 1; }
$t2 = __loadI64((($l0 + 24) & 0xFFFFFFFF));
$l3 = $t2;
$t3 = __loadI64((($l0 + 16) & 0xFFFFFFFF));
$t4 = (((($l3 < -6917529027641081856)) ? ((__shru64($l3, 56)) & 31) : $t3) === 0);
if ($t4) { break 1; }
F160::run($l1, ($l0 + 8) & 0xFFFFFFFF, 0);
$t5 = __loadI32($l1);
$l0 = $t5;
$t6 = ($l0 === 0);
if ($t6) { break 1; }
$t7 = F161::run($l0);
$t8 = (($t7 & 1) === 0);
if ($t8) { break 1; }
$t9 = F164::run($l0);
$l2 = $t9 ^ 1;
} while (false);
$__bloodpdfEngineG0 = ($l1 + 16) & 0xFFFFFFFF;
return $l2;
}
}
