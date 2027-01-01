<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F392 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9, $l10, $l11) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l12 = 0;
$l13 = 0;
$l14 = 0;
$l15 = 0.0;
$l16 = 0;
$l17 = 0;
$l18 = 0;
$l12 = ($__bloodpdfEngineG0 - 176) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l12;
F393::run(($l12 + 152) & 0xFFFFFFFF, $l9, $l10);
$l13 = 0;
do {
if (($addr = $l9 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l14 = $t0;
$t1 = ($l14 === 0);
if ($t1) { break 1; }
F364::run(($l12 + 88) & 0xFFFFFFFF, $l9, $l10, 0, 1244976);
if (($addr = $l12 + 88) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l15 = $t2;
$l13 = 1;
F364::run(($l12 + 72) & 0xFFFFFFFF, $l9, $l10, 1, 1244976);
if (($addr = $l12 + 72) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t3 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$t4 = ((\abs(($t3 - $l15))) > (0.5));
if ($t4) { break 1; }
F364::run(($l12 + 56) & 0xFFFFFFFF, $l9, $l10, 2, 1244976);
if (($addr = $l12 + 56) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t5 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$t6 = ((\abs(($t5 - $l15))) > (0.5));
if ($t6) { break 1; }
$l16 = 680;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t7 = (((int)(($l14 === 0))) === 0);
if ($t7) { break 1; }
$l13 = 0;
break 3;
} while (false);
do {
if (($addr = $l9 + 24) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t8 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l17 = ($t8 + $l16) & 0xFFFFFFFF;
if (($addr = $l17) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t9 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l18 = $t9;
$t10 = __loadI64((($l17 + 4294967288) & 0xFFFFFFFF));
$t11 = (((($l18 < -6917529027641081856)) ? (((($l18 >> 56) & 255)) & 31) : $t10) === 0);
if ($t11) { break 1; }
$l13 = 1;
$l17 = ($l17 + 4294967280) & 0xFFFFFFFF;
F364::run(($l12 + 40) & 0xFFFFFFFF, $l9, $l10, 1, $l17);
if (($addr = $l12 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t12 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$t13 = ((\abs(($t12 - $l15))) > (0.5));
if ($t13) { break 3; }
F364::run(($l12 + 24) & 0xFFFFFFFF, $l9, $l10, 2, $l17);
if (($addr = $l12 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t14 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$t15 = ((\abs(($t14 - $l15))) > (0.5));
if ($t15) { break 3; }
} while (false);
$l14 = (\is_int($v64 = $l14 + -1) ? $v64 : __add64($l14, -1));
$l16 = ($l16 + 920) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$t16 = F247::run($l9, $l10);
$l15 = $t16;
F248::run(($l12 + 8) & 0xFFFFFFFF, $l9, $l10, 0, 1244976);
__storeI328($l12 + 128, 1);
__storeI64($l12 + 104, 0);
__storeI64($l12 + 112, 0);
__storeI64($l12 + 120, 0);
if (($addr = $l12 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t17 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
__storeF64($l12 + 144, $t17);
if (($addr = $l12 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t18 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
__storeF64($l12 + 136, $t18);
if (($addr = $l10 + 264) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t19 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
F394::run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, ($l12 + 128) & 0xFFFFFFFF, ($l12 + 152) & 0xFFFFFFFF, 0, $t19, $l13, $l15, $l11, 0, 0, ($l12 + 104) & 0xFFFFFFFF);
$__bloodpdfEngineG0 = ($l12 + 176) & 0xFFFFFFFF;
}
}
