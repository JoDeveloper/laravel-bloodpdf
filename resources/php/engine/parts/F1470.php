<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1470 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l3 = 0;
$l4 = 0.0;
$l5 = 0;
$l3 = ($__bloodpdfEngineG0 - 64) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
__fill($__bloodpdfEngineM, $l3, 0, 59);
__storeI328($l3 + 55, 1);
if (($addr = $l1 + 216) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l4 = $t0;
$t1 = F1477::run($l4);
__storeI64($l3 + 32, $t1);
$t2 = F1477::run($l2);
__storeI64($l3 + 40, $t2);
if (($addr = $l1 + 192) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t3 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l1 + 200) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t4 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = $t4;
F1478::run($l3, $l0, (($l5 === 0)) ? 1298688 : $t3, $l5, $l4, $l2);
F721::run($l3);
$__bloodpdfEngineG0 = ($l3 + 64) & 0xFFFFFFFF;
}
}
