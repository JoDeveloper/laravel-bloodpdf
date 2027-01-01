<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F115 {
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
$t0 = __loadF64($l2 + 192);
$l12 = $t0;
$l13 = $l5 + $l12;
$l5 = $l4 + $l13;
do {
do {
$t1 = (((int)(($l12 > (0.01)))) === 0);
if ($t1) { break 1; }
$t2 = (((int)(($l13 >= ($l12 + (-0.01))))) === 0);
if ($t2) { break 1; }
$t3 = __loadI64($l3 + 16);
$l14 = $t3;
$t4 = __loadI64($l3 + 8);
$l15 = (($l14 < -6917529027641081856)) ? ((__shru64($l14, 56)) & 31) : $t4;
$t5 = ($l15 === 0);
if ($t5) { break 1; }
$t6 = __loadF64($l6 + 24);
$t7 = __loadF64($l6 + 32);
$l13 = $t6 + $t7;
$l16 = __sat_s64((\floor(((__fdiv(($l13 - $l4), $l12)) + (1.0E-6)))));
$l17 = __sat_s64((\ceil(((__fdiv(($l13 - $l5), $l12)) + (-1.0E-6)))));
$t8 = (int)(($l16 < $l17));
$l17 = __sub64($l16, $l17);
$t9 = ($t8 !== ((int)(($l17 < 0))));
if ($t9) { break 2; }
$t10 = ($l17 < 1);
if ($t10) { break 1; }
__storeI64($l11 + 140, 0);
__storeI32($l11 + 136, 1097345);
__storeI64($l11 + 148, 0);
__storeI32($l11 + 156, 0);
$t11 = __loadI32($l3);
$l3 = (($l14 < -6917529027641081856)) ? $l3 : $t11;
$l17 = (__ltu64($l17, 512)) ? $l17 : 512;
$l14 = $l17;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t12 = ($l14 === 0);
if ($t12) { break 2; }
F92::run(($l11 + 136) & 0xFFFFFFFF, $l3, $l15, 874514371);
$l14 = __add64($l14, -1);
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
$t13 = __loadI32($l2 + 328);
__storeI32($l11 + 116, $t13);
$t14 = __loadF64($l2 + 224);
$l4 = $t14;
$t15 = __loadF64($l2 + 216);
$l18 = $t15;
$t16 = __loadF64($l2 + 232);
$l19 = $t16;
$t17 = __loadF64($l2 + 240);
$l20 = $t17;
$t18 = __loadF64($l2 + 248);
$l21 = $t18;
$t19 = __loadF64($l2 + 256);
$l22 = $t19;
$t20 = __loadF64($l2 + 296);
$l23 = $t20;
$t21 = __loadF64($l2 + 304);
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
$t22 = __loadI32($l2 + 324);
$t23 = __loadI32($l2 + 312);
$t24 = F116::run($l0, $l1, $t22, ($l11 + 136) & 0xFFFFFFFF, 1244952, ($l2 + 72) & 0xFFFFFFFF, $t23, ($l2 + 144) & 0xFFFFFFFF, ($l11 + 8) & 0xFFFFFFFF, $l13 - ($l12 * ((float)$l16)), $l6, $l7, $l8, $l9, $l10);
$t25 = __loadI64($l11 + 152);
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
