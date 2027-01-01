<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2242 {
public static function run($l0, $l1, $l2, $l3, $l4) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l5 = ($__bloodpdfEngineG0 - 544) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l5;
$l6 = 0;
__fill($__bloodpdfEngineM, ($l5 + 440) & 0xFFFFFFFF, 0, 97);
__fill($__bloodpdfEngineM, ($l5 + 280) & 0xFFFFFFFF, 0, 129);
if (($addr = $l1 + 104) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l7 = $t0;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t1 = ($l7 === 0);
if ($t1) { break 2; }
if (($addr = $l1 + 96) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__copy($__bloodpdfEngineM, $l5, ($t2 + $l6) & 0xFFFFFFFF, 80);
$l7 = (\is_int($v64 = $l7 + -1) ? $v64 : __add64($l7, -1));
$l6 = ($l6 + 80) & 0xFFFFFFFF;
F684::run($l5);
F970::run(($l5 + 280) & 0xFFFFFFFF, $l5);
continue 1;
}
} while (false);
$l6 = 0;
do {
if (($addr = $l4 + 462) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t3 = \ord($__bloodpdfEngineM[$addr]);
$t4 = ($t3 !== 1);
if ($t4) { break 1; }
$l6 = ($l5 + 112) & 0xFFFFFFFF;
__copy($__bloodpdfEngineM, $l6, $l1, 168);
F786::run($l6);
$l6 = 1;
} while (false);
__storeI328($l5 + 104, $l6);
if (($addr = $l1 + 120) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t5 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l5 + 80, $t5);
if (($addr = $l1 + 128) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t6 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l5 + 88, $t6);
if (($addr = $l1 + 136) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t7 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l5 + 96, $t7);
F2285::run(($l5 + 80) & 0xFFFFFFFF);
F437::run(($l0 + 464) & 0xFFFFFFFF);
__fill($__bloodpdfEngineM, ($l0 + 1216) & 0xFFFFFFFF, 0, 1024);
__fill($__bloodpdfEngineM, ($l0 + 2296) & 0xFFFFFFFF, 0, 48);
$t8 = F292::run(64, 4, 1528626341);
$l6 = ($t8 & 0xFFFFFFFF);
__fill($__bloodpdfEngineM, $l6, 255, 256);
__storeI64($l0 + 2360, 64);
__storeI64($l0 + 2352, 64);
__storeI32($l0 + 2348, 0);
__storeI32($l0 + 2344, $l6);
__storeI64($l0 + 2240, 0);
__storeI64($l0 + 2248, 0);
__storeI64($l0 + 2256, 0);
__storeI328($l0 + 2264, 0);
__fill($__bloodpdfEngineM, ($l0 + 2368) & 0xFFFFFFFF, 0, 432);
__copy($__bloodpdfEngineM, ($l0 + 776) & 0xFFFFFFFF, ($l5 + 280) & 0xFFFFFFFF, 264);
__storeI64($l0 + 2832, 4294967295);
__copy($__bloodpdfEngineM, $l0, $l4, 464);
__copy($__bloodpdfEngineM, ($l0 + 1040) & 0xFFFFFFFF, ($l5 + 104) & 0xFFFFFFFF, 176);
__storeF64($l0 + 2824, $l3);
__storeF64($l0 + 2816, $l2);
__storeI64($l0 + 2808, 4624971637328130867);
__storeI64($l0 + 2800, 4622945017495814144);
if (($addr = $l5 + 96) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t9 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 2288, $t9);
if (($addr = $l5 + 88) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t10 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 2280, $t10);
if (($addr = $l5 + 80) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t11 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 2272, $t11);
$__bloodpdfEngineG0 = ($l5 + 544) & 0xFFFFFFFF;
}
}
