<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1535 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l3 = 0;
$l3 = ($__bloodpdfEngineG0 - 6256) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
F497::run(($l3 + 3128) & 0xFFFFFFFF, $l0, $l1);
do {
do {
if (($addr = $l3 + 4616) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t0 = \ord($__bloodpdfEngineM[$addr]);
$l1 = $t0;
$t1 = ($l1 === 2);
if ($t1) { break 1; }
$t2 = ($l1 !== 3);
if ($t2) { break 2; }
if (($addr = $l3 + 4608) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t3 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$t4 = ($t3 == (0.0));
if ($t4) { break 2; }
} while (false);
__storeI328($l3 + 4616, 0);
__storeI64($l3 + 4608, 0);
__storeI64($l3 + 4600, 0);
} while (false);
do {
do {
if (($addr = $l3 + 4688) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t5 = \ord($__bloodpdfEngineM[$addr]);
$l1 = $t5;
$t6 = ($l1 === 2);
if ($t6) { break 1; }
$t7 = ($l1 !== 3);
if ($t7) { break 2; }
if (($addr = $l3 + 4680) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t8 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$t9 = ($t8 == (0.0));
if ($t9) { break 2; }
} while (false);
$l1 = ($l3 + 4672) & 0xFFFFFFFF;
__storeI64($l1 + 8, 0);
__storeI64($l1, 0);
__storeI328($l3 + 4688, ($l2 ^ 4294967295) & 1);
} while (false);
do {
do {
if (($addr = $l3 + 4712) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t10 = \ord($__bloodpdfEngineM[$addr]);
$l1 = $t10;
$t11 = ($l1 === 2);
if ($t11) { break 1; }
$t12 = ($l1 !== 3);
if ($t12) { break 2; }
if (($addr = $l3 + 4704) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t13 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$t14 = ($t13 == (0.0));
if ($t14) { break 2; }
} while (false);
__storeI64($l3 + 4704, 0);
__storeI64($l3 + 4696, 0);
__storeI328($l3 + 4712, ($l2 & 1) ? 0 : 4);
} while (false);
__copy($__bloodpdfEngineM, $l3, ($l3 + 3128) & 0xFFFFFFFF, 3128);
$t15 = F139::run($l0, $l3);
$l0 = $t15;
$__bloodpdfEngineG0 = ($l3 + 6256) & 0xFFFFFFFF;
return $l0;
}
}
