<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F114 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9, $l10) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l11 = 0;
$l12 = 0.0;
$l13 = 0.0;
$l14 = 0;
$l15 = 0;
$l16 = 0;
$l17 = 0;
$l18 = 0.0;
$l19 = 0.0;
$l20 = 0.0;
$l21 = 0.0;
$l22 = 0.0;
$l23 = 0.0;
$l24 = 0.0;
$l11 = ($__bloodpdfEngineG0 - 160) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l11;
if (($addr = $l2 + 192) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l12 = $t0;
$l13 = $l5 + $l12;
$l5 = $l4 + $l13;
do {
do {
$t1 = (((int)(($l12 > (0.01)))) === 0);
if ($t1) { break 1; }
$t2 = (((int)(($l13 >= ($l12 + (-0.01))))) === 0);
if ($t2) { break 1; }
if (($addr = $l3 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t3 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l14 = $t3;
if (($addr = $l3 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t4 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l15 = (($l14 < -6917529027641081856)) ? (((($l14 >> 56) & 255)) & 31) : $t4;
$t5 = ($l15 === 0);
if ($t5) { break 1; }
if (($addr = $l6 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t6 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l6 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t7 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l13 = $t6 + $t7;
$l16 = __sat_s64((\floor(((__fdiv(($l13 - $l4), $l12)) + (1.0E-6)))));
$l17 = __sat_s64((\ceil(((__fdiv(($l13 - $l5), $l12)) + (-1.0E-6)))));
$t8 = (int)(($l16 < $l17));
$l17 = (\is_int($v64 = $l16 - $l17) ? $v64 : __sub64($l16, $l17));
$t9 = ($t8 !== ((int)(($l17 < 0))));
if ($t9) { break 2; }
$t10 = ($l17 < 1);
if ($t10) { break 1; }
__storeI64($l11 + 140, 0);
__storeI32($l11 + 136, 1097352);
__storeI64($l11 + 148, 0);
__storeI32($l11 + 156, 0);
if (($addr = $l3) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t11 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l3 = (($l14 < -6917529027641081856)) ? $l3 : $t11;
$l17 = ((($l17 ^ \PHP_INT_MIN) < (512 ^ \PHP_INT_MIN))) ? $l17 : 512;
$l14 = $l17;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t12 = ($l14 === 0);
if ($t12) { break 2; }
F92::run(($l11 + 136) & 0xFFFFFFFF, $l3, $l15, 874514371);
$l14 = (\is_int($v64 = $l14 + -1) ? $v64 : __add64($l14, -1));
continue 1;
}
} while (false);
__storeI328($l11 + 128, 0);
__storeI32($l11 + 112, 4294967295);
__storeI64($l11 + 8, 0);
__storeI64($l11 + 16, 0);
__storeI64($l11 + 24, 0);
__storeI64($l11 + 32, 0);
__storeI328($l11 + 129, (int)(($l8 !== 0)));
if (($addr = $l2 + 328) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t13 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l11 + 116, $t13);
if (($addr = $l2 + 224) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t14 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l4 = $t14;
if (($addr = $l2 + 216) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t15 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l18 = $t15;
if (($addr = $l2 + 232) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t16 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l19 = $t16;
if (($addr = $l2 + 240) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t17 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l20 = $t17;
if (($addr = $l2 + 248) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t18 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l21 = $t18;
if (($addr = $l2 + 256) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t19 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l22 = $t19;
if (($addr = $l2 + 296) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t20 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l23 = $t20;
if (($addr = $l2 + 304) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t21 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l24 = $t21;
__storeI64($l11 + 120, -1);
__storeF64($l11 + 104, $l24);
__storeF64($l11 + 96, $l23);
__storeF64($l11 + 88, $l12 * (__u64tof($l17)));
__storeF64($l11 + 80, $l22);
__storeF64($l11 + 72, $l21);
__storeF64($l11 + 64, $l20);
__storeF64($l11 + 56, $l19);
__storeF64($l11 + 40, $l18);
__storeF64($l11 + 48, (($l4 > (0.0))) ? $l4 : $l18);
if (($addr = $l2 + 324) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t22 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l2 + 312) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t23 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t24 = F115::run($l0, $l1, $t22, ($l11 + 136) & 0xFFFFFFFF, 1244976, ($l2 + 72) & 0xFFFFFFFF, $t23, ($l2 + 144) & 0xFFFFFFFF, ($l11 + 8) & 0xFFFFFFFF, $l13 - ($l12 * ((float)$l16)), $l6, $l7, $l8, $l9, $l10);
if (($addr = $l11 + 152) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t25 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t26 = ($t25 < 1);
if ($t26) { break 1; }
F64::run(($l11 + 136) & 0xFFFFFFFF);
} while (false);
$__bloodpdfEngineG0 = ($l11 + 160) & 0xFFFFFFFF;
$s0 = $l5;
return $s0;
} while (false);
F45::run(437257185, 56);
throw new \RuntimeException('wasm trap: unreachable');
}
}
