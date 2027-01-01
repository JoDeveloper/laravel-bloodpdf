<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1050 {
public static function run($l0, $l1) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l2 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
F1992::run(($l2 + 8) & 0xFFFFFFFF, $l1);
if (($addr = $l2 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$t1 = F1676::run($t0 * (255.0));
$l3 = $t1;
if (($addr = $l2 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$t3 = F1676::run($t2 * (255.0));
$l4 = $t3;
if (($addr = $l2 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t4 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$t5 = F1676::run($t4 * (255.0));
$l5 = $t5;
if (($addr = $l1 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t6 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$t7 = F1676::run($t6 * (255.0));
__storeI328($l0 + 3, $t7);
__storeI328($l0 + 2, $l5);
__storeI328($l0 + 1, $l4);
__storeI328($l0, $l3);
$__bloodpdfEngineG0 = ($l2 + 32) & 0xFFFFFFFF;
}
}
