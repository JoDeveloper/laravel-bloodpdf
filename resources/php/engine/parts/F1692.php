<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1692 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0.0;
$l8 = 0.0;
$l3 = ($__bloodpdfEngineG0 - 2848) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
$l4 = 0;
__fill($__bloodpdfEngineM, ($l3 + 1816) & 0xFFFFFFFF, 0, 288);
do {
$t0 = __loadI64($l2 + 16);
$l5 = $t0;
$t1 = __loadI64($l2 + 8);
$t2 = (((($l5 < -6917529027641081856)) ? ((__shru64($l5, 56)) & 31) : $t1) === 0);
if ($t2) { break 1; }
do {
$t3 = F381::run(($l1 + 2176) & 0xFFFFFFFF, $l2);
$l5 = $t3;
$t4 = (($l5 & 255) !== 1);
if ($t4) { break 1; }
$t5 = __loadI32($l1 + 3128);
$l4 = $t5;
$t6 = __loadI64($l1 + 3136);
$l6 = $t6;
$t7 = F1684::run((($l6 === 0)) ? 1298368 : $l4, $l6, ((__shru64($l5, 32)) & 0xFFFFFFFF));
$l5 = $t7;
$t8 = !__ltu64($l5, $l6);
if ($t8) { break 1; }
__storeI64($l0 + 24, 0);
__storeI64($l0 + 32, 0);
$l2 = ($l4 + (__mul32((($l5 & 0xFFFFFFFF)), 96))) & 0xFFFFFFFF;
$t9 = __loadI32($l2 + 80);
__storeF64($l0 + 16, ((float)$t9) * (0.75));
$t10 = __loadI32($l2 + 76);
__storeF64($l0 + 8, ((float)$t10) * (0.75));
$l4 = 1;
break 2;
} while (false);
$l1 = ($l1 + 2688) & 0xFFFFFFFF;
F300::run(($l3 + 2744) & 0xFFFFFFFF, $l1, $l2, 0);
do {
do {
do {
$t11 = __loadI328U($l3 + 2744);
$t12 = ($t11 === 0);
if ($t12) { break 1; }
$l2 = ($l3 + 2752) & 0xFFFFFFFF;
break 2;
} while (false);
F301::run(($l3 + 2712) & 0xFFFFFFFF, $l1, $l2);
do {
do {
do {
$t13 = __loadI328U($l3 + 2712);
$t14 = ($t13 === 0);
if ($t14) { break 1; }
$t15 = __loadI64($l3 + 2736);
__storeI64($l3 + 2384, $t15);
$t16 = __loadI64($l3 + 2728);
__storeI64($l3 + 2376, $t16);
$t17 = __loadI64($l3 + 2720);
__storeI64($l3 + 2368, $t17);
__copy($__bloodpdfEngineM, (($l3 + 2248) & 0xFFFFFFFF) | 1, ($l3 + 2361) & 0xFFFFFFFF, 103);
break 2;
} while (false);
F65::run($l3, $l2);
$t18 = __loadI64($l3 + 16);
$l5 = $t18;
__storeI64($l3 + 2704, $l5);
$t19 = __loadI64($l3 + 8);
$l6 = $t19;
__storeI64($l3 + 2696, $l6);
$t20 = __loadI32($l3 + 4);
__storeI32($l3 + 2692, $t20);
$t21 = __loadI32($l3);
$l2 = $t21;
__storeI32($l3 + 2688, $l2);
do {
do {
do {
do {
$l4 = (int)(($l5 < -6917529027641081856));
$l6 = ($l4) ? ((__shru64($l5, 56)) & 31) : $l6;
$t22 = __ltu64(4, $l6);
if ($t22) { break 1; }
$t23 = ($l5 < 1);
if ($t23) { break 6; }
$l2 = ($l3 + 2688) & 0xFFFFFFFF;
break 2;
} while (false);
do {
$t24 = ($l6 === 5);
if ($t24) { break 1; }
$t25 = __loadI328S(((((($l5 < -6917529027641081856)) ? (($l3 + 2688) & 0xFFFFFFFF) : $l2) + 5) & 0xFFFFFFFF));
$t26 = (__s32($t25) <= __s32(4294967231));
if ($t26) { break 4; }
} while (false);
__storeI64($l3 + 2240, -5764607523034234880);
__storeI64($l3 + 2232, 5);
__storeI32($l3 + 2228, 0);
__storeI32($l3 + 2224, ($l4) ? (($l3 + 2688) & 0xFFFFFFFF) : $l2);
do {
$t27 = F302::run(($l3 + 2224) & 0xFFFFFFFF, 1225200);
$t28 = $t27 & 1;
if ($t28) { break 1; }
$t29 = __loadI64($l3 + 2704);
$t30 = ($t29 < 1);
if ($t30) { break 6; }
$l2 = ($l3 + 2688) & 0xFFFFFFFF;
break 2;
} while (false);
$t31 = F303::run(($l3 + 2688) & 0xFFFFFFFF);
F304::run(($l3 + 2488) & 0xFFFFFFFF, $l1, $t31, ($l3 + 2688) & 0xFFFFFFFF, 0);
do {
$t32 = __loadI328U($l3 + 2488);
$t33 = ($t32 === 0);
if ($t33) { break 1; }
do {
$t34 = __loadI64($l3 + 2704);
$t35 = ($t34 < 1);
if ($t35) { break 1; }
F64::run(($l3 + 2688) & 0xFFFFFFFF);
} while (false);
__copy($__bloodpdfEngineM, ($l3 + 2592) & 0xFFFFFFFF, ($l3 + 2496) & 0xFFFFFFFF, 96);
$l2 = ($l3 + 2592) & 0xFFFFFFFF;
break 7;
} while (false);
F305::run(($l3 + 2248) & 0xFFFFFFFF, 0, ($l3 + 2688) & 0xFFFFFFFF);
do {
$t36 = __loadI328U($l3 + 2248);
$t37 = $t36;
if ($t37) { break 1; }
$t38 = __loadI328U($l3 + 2256);
$l2 = $t38;
__copy($__bloodpdfEngineM, ($l3 + 2361) & 0xFFFFFFFF, ($l3 + 2257) & 0xFFFFFFFF, 103);
do {
$t39 = __loadI64($l3 + 2704);
$t40 = ($t39 < 1);
if ($t40) { break 1; }
F64::run(($l3 + 2688) & 0xFFFFFFFF);
} while (false);
__storeI328($l3 + 2248, $l2);
__copy($__bloodpdfEngineM, (($l3 + 2248) & 0xFFFFFFFF) | 1, ($l3 + 2361) & 0xFFFFFFFF, 103);
$t41 = $l2;
if ($t41 === 0) { break 8; } elseif ($t41 === 1) { break 5; } else { break 3; }
} while (false);
$l2 = ($l3 + 2256) & 0xFFFFFFFF;
$t42 = __loadI64($l2 + 16);
__storeI64($l3 + 2480, $t42);
$t43 = __loadI64($l2 + 8);
__storeI64($l3 + 2472, $t43);
$t44 = __loadI64($l2);
__storeI64($l3 + 2464, $t44);
$l2 = ($l3 + 2464) & 0xFFFFFFFF;
$t45 = __loadI64($l3 + 2704);
$t46 = ($t45 < 1);
if ($t46) { break 1; }
F64::run(($l3 + 2688) & 0xFFFFFFFF);
} while (false);
F64::run($l2);
break 4;
} while (false);
F289::run(($l3 + 2248) & 0xFFFFFFFF);
break 3;
} while (false);
F52::run(1245349413, 38);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t47 = __loadI64($l3 + 2272);
__storeI64($l3 + 2120, $t47);
$t48 = __loadI64($l3 + 2264);
__storeI64($l3 + 2112, $t48);
$t49 = __loadI64($l3 + 2256);
__storeI64($l3 + 2104, $t49);
F1344::run(($l3 + 1816) & 0xFFFFFFFF, ($l3 + 2104) & 0xFFFFFFFF);
do {
$t50 = __loadI64($l3 + 2120);
$t51 = ($t50 < 1);
if ($t51) { break 1; }
F64::run(($l3 + 2104) & 0xFFFFFFFF);
} while (false);
__copy($__bloodpdfEngineM, ($l3 + 1536) & 0xFFFFFFFF, ($l3 + 1816) & 0xFFFFFFFF, 280);
do {
$t52 = __loadI64($l3 + 2096);
$l5 = $t52;
$t53 = (($l5 & 255) !== 1);
if ($t53) { break 1; }
$l4 = 1;
F1345::run(($l3 + 24) & 0xFFFFFFFF, ($l3 + 1536) & 0xFFFFFFFF, ((__shru64($l5, 32)) & 0xFFFFFFFF), 1);
F340::run(($l3 + 1536) & 0xFFFFFFFF);
$t54 = __loadF64($l3 + 1504);
$l7 = $t54;
$t55 = __loadF64($l3 + 1512);
$l8 = $t55;
$t56 = __loadI64($l3 + 1520);
$l5 = $t56;
F1346::run(($l3 + 24) & 0xFFFFFFFF);
__storeI64($l0 + 32, $l5);
__storeI64($l0 + 24, 1);
__storeF64($l0 + 16, (($l8 > (0.0))) ? $l8 : (100.0));
__storeF64($l0 + 8, (($l7 > (0.0))) ? $l7 : (100.0));
break 5;
} while (false);
F340::run(($l3 + 1816) & 0xFFFFFFFF);
} while (false);
$l4 = 0;
break 3;
} while (false);
__copy($__bloodpdfEngineM, ($l3 + 2368) & 0xFFFFFFFF, $l2, 96);
__copy($__bloodpdfEngineM, (($l3 + 2248) & 0xFFFFFFFF) | 1, ($l3 + 2361) & 0xFFFFFFFF, 103);
} while (false);
__copy($__bloodpdfEngineM, ($l3 + 2128) & 0xFFFFFFFF, ($l3 + 2256) & 0xFFFFFFFF, 96);
$t57 = __loadI32($l3 + 2204);
$l2 = $t57;
$t58 = __loadI32($l3 + 2208);
$l1 = $t58;
F1343::run(($l3 + 2128) & 0xFFFFFFFF);
__storeI64($l0 + 24, 0);
__storeI64($l0 + 32, 0);
__storeF64($l0 + 16, ((float)$l1) * (0.75));
__storeF64($l0 + 8, ((float)$l2) * (0.75));
$l4 = 1;
} while (false);
__storeI328($l0, $l4);
$__bloodpdfEngineG0 = ($l3 + 2848) & 0xFFFFFFFF;
}
}
