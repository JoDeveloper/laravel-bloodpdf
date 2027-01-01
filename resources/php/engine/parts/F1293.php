<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1293 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l10 = 0;
$l11 = 0.0;
$l12 = 0;
$l13 = 0;
$l14 = 0;
$l15 = 0;
$l16 = 0;
$l17 = 0;
$l18 = 0;
$l19 = 0;
$l20 = 0;
$l21 = 0.0;
$l22 = 0.0;
$l23 = 0.0;
$l10 = __sub64($l5, $l4);
$l5 = (__ltu64($l5, $l10)) ? 0 : $l10;
$l10 = __sub64($l3, $l4);
$l3 = (__ltu64($l3, $l10)) ? 0 : $l10;
$l11 = $l7 * (0.5);
$l2 = ($l2 + (__mul32((($l4 & 0xFFFFFFFF)), 28))) & 0xFFFFFFFF;
$l12 = __mul32((($l1 & 0xFFFFFFFF)), 1624);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
do {
do {
do {
do {
$t0 = ($l5 === 0);
if ($t0) { break 1; }
$t1 = ($l3 === 0);
if ($t1) { break 2; }
$t2 = __loadI3216U((($l2 + 20) & 0xFFFFFFFF));
$l13 = $t2;
$t3 = ($l13 === 65535);
if ($t3) { break 6; }
do {
$t4 = $l13;
if ($t4) { break 1; }
$t5 = __loadI32($l2);
F1290::run($l0, $t5);
} while (false);
$t6 = __loadI64($l0 + 32);
$t7 = !__ltu64($l1, $t6);
if ($t7) { break 3; }
$t8 = __loadI32($l0 + 24);
$l14 = ($t8 + $l12) & 0xFFFFFFFF;
$t9 = F279::run($l14, $l13);
$l15 = $t9;
$t10 = __loadI328U((($l2 + 24) & 0xFFFFFFFF));
$t11 = $t10;
if ($t11) { break 4; }
$l4 = 0;
$l10 = 0;
do {
$t12 = __loadI3216U($l14 + 772);
$t13 = ($l13 >= $t12);
if ($t13) { break 1; }
do {
do {
do {
$t14 = __loadI3216U($l14 + 768);
$l16 = $t14;
$t15 = $l16;
if ($t15) { break 1; }
$l4 = 0;
break 2;
} while (false);
$l17 = $l13;
$t16 = __loadI6432U($l14 + 712);
$l18 = $t16;
$t17 = __loadI32($l14 + 40);
$l19 = $t17;
$t18 = __loadI64($l14 + 48);
$l20 = $t18;
do {
do {
$t19 = __loadI3216U($l14 + 770);
$t20 = $t19;
if ($t20) { break 1; }
$l4 = 0;
$l10 = 0;
$l18 = __add64(($l17 << (1 & 63)), $l18);
$t21 = __ltu64($l20, (__add64($l18, 4)));
if ($t21) { break 5; }
$t22 = F259::run($l19, $l20, $l18);
$l17 = ($t22 & 65535) << (1 & 63);
$t23 = F259::run($l19, $l20, __add64($l18, 2));
$l18 = ($t23 & 65535) << (1 & 63);
break 2;
} while (false);
$l4 = 0;
$l10 = 0;
$l18 = __add64(($l17 << (2 & 63)), $l18);
$t24 = __ltu64($l20, (__add64($l18, 8)));
if ($t24) { break 4; }
$t25 = F258::run($l19, $l20, $l18);
$l17 = $t25;
$t26 = F258::run($l19, $l20, __add64($l18, 4));
$l18 = $t26;
} while (false);
$l4 = 0;
$t27 = __ltu64($l17, $l18);
if ($t27) { break 2; }
} while (false);
$l10 = 0;
break 2;
} while (false);
$l10 = 0;
$t28 = __ltu64((__sub64($l18, $l17)), 10);
if ($t28) { break 1; }
$l4 = 0;
$l10 = 0;
$t29 = __loadI6432U($l14 + 720);
$l17 = __add64($l17, $t29);
$t30 = __ltu64($l20, (__add64($l17, 10)));
if ($t30) { break 1; }
$t31 = F264::run($l19, $l20, __add64($l17, 2));
$t32 = F264::run($l19, $l20, __add64($l17, 6));
$l10 = \unpack('q', \pack('e', (__fdiv((((((float)__s32((__s16_32($t31 & 65535)))) + ((float)__s32((__s16_32($t32 & 65535))))) * (0.5)) * (1000.0)), ((float)$l16)))))[1];
$l4 = 1;
} while (false);
$l15 = $l15 & 65535;
do {
$t33 = ($l4 !== 1);
if ($t33) { break 1; }
$l21 = \unpack('e', \pack('q', $l10))[1];
$l22 = $l11 - $l21;
$l21 = ($l15) ? $l22 : ((($l21 < (0.0))) ? $l7 : $l22);
break 6;
} while (false);
$l21 = ($l15) ? (($l7 - ((float)$l15)) * (0.5)) : $l7;
break 5;
} while (false);
return;
} while (false);
F48::run(2049599813, 4);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(2049599813, 33);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t34 = __loadF32((($l2 + 4) & 0xFFFFFFFF));
$l21 = $t34;
} while (false);
$t35 = F123::run($l14, $l13, 0, 65535);
$l13 = $t35;
$t36 = F74::run($l9, 4, 4099199627);
__storeF32($t36, __f32(($l8 * (__fdiv(($l6 + $l21), (1000.0))))));
$t37 = __loadF32((($l2 + 8) & 0xFFFFFFFF));
$l23 = $t37;
$t38 = F74::run($l9, 4, 4099199627);
__storeF32($t38, __f32(($l8 * (__fdiv($l23, (1000.0))))));
$t39 = F74::run($l9, 4, 4099199627);
__storeF32($t39, __f32((float)($l13 & 65535)));
} while (false);
$l5 = __add64($l5, -1);
$l3 = __add64($l3, -1);
$l2 = ($l2 + 28) & 0xFFFFFFFF;
continue 1;
}
}
}
