<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1424 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0.0;
$l3 = ($__bloodpdfEngineG0 - 1424) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
$l4 = 0;
__fill($__bloodpdfEngineM, ($l3 + 472) & 0xFFFFFFFF, 0, 280);
do {
$t0 = __loadI64($l2 + 16);
$l5 = $t0;
$t1 = __loadI64($l2 + 8);
$t2 = (((($l5 < -6917529027641081856)) ? ((__shru64($l5, 56)) & 31) : $t1) === 0);
if ($t2) { break 1; }
do {
$t3 = F492::run(($l1 + 2056) & 0xFFFFFFFF, $l2);
$l5 = $t3;
$t4 = (($l5 & 255) !== 1);
if ($t4) { break 1; }
$l5 = __shru64($l5, 32);
$t5 = ($l5 === 0);
if ($t5) { break 1; }
$l5 = __add64($l5, -1);
$t6 = __loadI64($l1 + 2864);
$t7 = !__ltu64($l5, $t6);
if ($t7) { break 1; }
__storeI64($l0 + 24, 0);
__storeI64($l0 + 32, 0);
$t8 = __loadI32($l1 + 2856);
$l2 = ($t8 + (__mul32((($l5 & 0xFFFFFFFF)), 96))) & 0xFFFFFFFF;
$t9 = __loadI32($l2 + 80);
__storeF64($l0 + 16, ((float)$t9) * (0.75));
$t10 = __loadI32($l2 + 76);
__storeF64($l0 + 8, ((float)$t10) * (0.75));
$l4 = 1;
break 2;
} while (false);
$l4 = ($l1 + 2440) & 0xFFFFFFFF;
F826::run(($l3 + 1320) & 0xFFFFFFFF, $l4, $l2, 0);
do {
do {
do {
do {
do {
$t11 = __loadI328U($l3 + 1320);
$t12 = ($t11 === 0);
if ($t12) { break 1; }
__copy($__bloodpdfEngineM, ($l3 + 1016) & 0xFFFFFFFF, ($l3 + 1328) & 0xFFFFFFFF, 96);
break 2;
} while (false);
F827::run(($l3 + 1288) & 0xFFFFFFFF, $l4, $l2);
do {
do {
$t13 = __loadI328U($l3 + 1288);
$t14 = ($t13 === 0);
if ($t14) { break 1; }
$t15 = __loadI64($l3 + 1312);
__storeI64($l3 + 1032, $t15);
$t16 = __loadI64($l3 + 1304);
__storeI64($l3 + 1024, $t16);
$t17 = __loadI64($l3 + 1296);
__storeI64($l3 + 1016, $t17);
__storeI328($l3 + 56, 1);
__copy($__bloodpdfEngineM, (($l3 + 56) & 0xFFFFFFFF) | 1, ($l3 + 1009) & 0xFFFFFFFF, 103);
break 2;
} while (false);
F59::run(($l3 + 32) & 0xFFFFFFFF, $l2);
$t18 = __loadI64($l3 + 48);
$l5 = $t18;
__storeI64($l3 + 1280, $l5);
$t19 = __loadI64($l3 + 40);
$l6 = $t19;
__storeI64($l3 + 1272, $l6);
$t20 = __loadI32($l3 + 36);
__storeI32($l3 + 1268, $t20);
$t21 = __loadI32($l3 + 32);
$l2 = $t21;
__storeI32($l3 + 1264, $l2);
do {
$l1 = (int)(($l5 < -6917529027641081856));
$l6 = ($l1) ? ((__shru64($l5, 56)) & 31) : $l6;
$t22 = __ltu64(4, $l6);
if ($t22) { break 1; }
$t23 = ($l5 < 1);
if ($t23) { break 6; }
$l2 = ($l3 + 1264) & 0xFFFFFFFF;
break 5;
} while (false);
do {
do {
$l1 = ($l1) ? (($l3 + 1264) & 0xFFFFFFFF) : $l2;
$t24 = __loadI328S($l1);
$t25 = (__s32($t24) <= __s32(4294967231));
if ($t25) { break 1; }
do {
$t26 = ($l6 === 5);
if ($t26) { break 1; }
$t27 = __loadI328S(((((($l5 < -6917529027641081856)) ? (($l3 + 1264) & 0xFFFFFFFF) : $l2) + 5) & 0xFFFFFFFF));
$t28 = (__s32($t27) <= __s32(4294967231));
if ($t28) { break 3; }
} while (false);
__storeI64($l3 + 888, -5764607523034234880);
__storeI32($l3 + 876, 0);
__storeI32($l3 + 872, $l1);
__storeI64($l3 + 880, 5);
F828::run(($l3 + 8) & 0xFFFFFFFF, ($l3 + 872) & 0xFFFFFFFF);
__storeI32($l3 + 1116, 0);
$t29 = __loadI64($l3 + 24);
$l5 = $t29;
__storeI64($l3 + 1128, $l5);
$t30 = __loadI64($l3 + 16);
$l6 = $t30;
__storeI64($l3 + 1120, $l6);
$t31 = __loadI32($l3 + 8);
$l1 = $t31;
__storeI32($l3 + 1112, $l1);
$l2 = 1;
do {
$l7 = (int)(($l5 < -6917529027641081856));
$t32 = ((($l7) ? ((__shru64($l5, 56)) & 31) : $l6) !== 5);
if ($t32) { break 1; }
$t33 = F20::run(($l7) ? (($l3 + 1112) & 0xFFFFFFFF) : $l1, 300373, 5);
$l2 = (int)(($t33 !== 0));
} while (false);
do {
$t34 = ($l5 < 1);
if ($t34) { break 1; }
F61::run(($l3 + 1112) & 0xFFFFFFFF);
} while (false);
do {
$t35 = ($l2 === 0);
if ($t35) { break 1; }
$t36 = __loadI64($l3 + 1280);
$t37 = ($t36 < 1);
if ($t37) { break 8; }
$l2 = ($l3 + 1264) & 0xFFFFFFFF;
break 7;
} while (false);
$t38 = F829::run(($l3 + 1264) & 0xFFFFFFFF);
F830::run(($l3 + 1160) & 0xFFFFFFFF, $l4, $t38, ($l3 + 1264) & 0xFFFFFFFF, 0);
do {
$t39 = __loadI328U($l3 + 1160);
$t40 = ($t39 === 0);
if ($t40) { break 1; }
do {
$t41 = __loadI64($l3 + 1280);
$t42 = ($t41 < 1);
if ($t42) { break 1; }
F61::run(($l3 + 1264) & 0xFFFFFFFF);
} while (false);
__copy($__bloodpdfEngineM, ($l3 + 1016) & 0xFFFFFFFF, ($l3 + 1168) & 0xFFFFFFFF, 96);
break 5;
} while (false);
F831::run(($l3 + 896) & 0xFFFFFFFF, 0, ($l3 + 1264) & 0xFFFFFFFF);
do {
do {
$t43 = __loadI328U($l3 + 896);
$t44 = $t43;
if ($t44) { break 1; }
$t45 = __loadI328U($l3 + 904);
$l2 = $t45;
__copy($__bloodpdfEngineM, ($l3 + 1009) & 0xFFFFFFFF, ($l3 + 905) & 0xFFFFFFFF, 103);
do {
$t46 = __loadI64($l3 + 1280);
$t47 = ($t46 < 1);
if ($t47) { break 1; }
F61::run(($l3 + 1264) & 0xFFFFFFFF);
} while (false);
__storeI328($l3 + 56, $l2);
__copy($__bloodpdfEngineM, (($l3 + 56) & 0xFFFFFFFF) | 1, ($l3 + 1009) & 0xFFFFFFFF, 103);
$t48 = $l2;
if ($t48 === 0) { break 7; } elseif ($t48 === 1) { break 5; } else { break 2; }
} while (false);
$l2 = ($l3 + 904) & 0xFFFFFFFF;
$t49 = __loadI64($l2 + 16);
__storeI64($l3 + 1152, $t49);
$t50 = __loadI64($l2 + 8);
__storeI64($l3 + 1144, $t50);
$t51 = __loadI64($l2);
__storeI64($l3 + 1136, $t51);
$l2 = ($l3 + 1136) & 0xFFFFFFFF;
$t52 = __loadI64($l3 + 1280);
$t53 = ($t52 < 1);
if ($t53) { break 7; }
F61::run(($l3 + 1264) & 0xFFFFFFFF);
break 7;
} while (false);
F714::run(($l3 + 56) & 0xFFFFFFFF);
break 7;
} while (false);
F46::run(1245349413, 38);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F46::run(1245349413, 38);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t54 = __loadI64($l3 + 1032);
__storeI64($l3 + 768, $t54);
$t55 = __loadI64($l3 + 1024);
__storeI64($l3 + 760, $t55);
$t56 = __loadI64($l3 + 1016);
__storeI64($l3 + 752, $t56);
F1197::run(($l3 + 472) & 0xFFFFFFFF, ($l3 + 752) & 0xFFFFFFFF);
do {
$t57 = __loadI64($l3 + 768);
$t58 = ($t57 < 1);
if ($t58) { break 1; }
F61::run(($l3 + 752) & 0xFFFFFFFF);
} while (false);
__copy($__bloodpdfEngineM, ($l3 + 200) & 0xFFFFFFFF, ($l3 + 472) & 0xFFFFFFFF, 272);
do {
$t59 = __loadI64($l3 + 744);
$l5 = $t59;
$t60 = (($l5 & 255) !== 1);
if ($t60) { break 1; }
F1198::run(($l3 + 160) & 0xFFFFFFFF, ($l3 + 200) & 0xFFFFFFFF, ((__shru64($l5, 32)) & 0xFFFFFFFF));
F450::run(($l3 + 200) & 0xFFFFFFFF);
$t61 = __loadF64($l3 + 168);
$l8 = $t61;
__storeF64($l0 + 16, (($l8 > (0.0))) ? $l8 : (100.0));
$t62 = __loadF64($l3 + 160);
$l8 = $t62;
__storeF64($l0 + 8, (($l8 > (0.0))) ? $l8 : (100.0));
$t63 = __loadF64($l3 + 176);
$l8 = $t63;
$l2 = (int)(($l8 > (0.001)));
__storeI64($l0 + 32, ($l2) ? (\unpack('q', \pack('e', $l8))[1]) : 0);
__storeI64($l0 + 24, $l2);
$l4 = 1;
break 6;
} while (false);
F450::run(($l3 + 472) & 0xFFFFFFFF);
break 4;
} while (false);
__storeI328($l3 + 56, 0);
__copy($__bloodpdfEngineM, (($l3 + 56) & 0xFFFFFFFF) | 1, ($l3 + 1009) & 0xFFFFFFFF, 103);
} while (false);
__copy($__bloodpdfEngineM, ($l3 + 776) & 0xFFFFFFFF, ($l3 + 1016) & 0xFFFFFFFF, 96);
$t64 = __loadI32($l3 + 852);
$l2 = $t64;
$t65 = __loadI32($l3 + 856);
$l4 = $t65;
F1425::run(($l3 + 776) & 0xFFFFFFFF);
__storeI64($l0 + 24, 0);
__storeI64($l0 + 32, 0);
__storeF64($l0 + 16, ((float)$l4) * (0.75));
__storeF64($l0 + 8, ((float)$l2) * (0.75));
$l4 = 1;
break 3;
} while (false);
F61::run($l2);
} while (false);
$l4 = 0;
} while (false);
__storeI328($l0, $l4);
$__bloodpdfEngineG0 = ($l3 + 1424) & 0xFFFFFFFF;
}
}
