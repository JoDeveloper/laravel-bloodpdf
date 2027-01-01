<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F983 {
public static function run($l0, $l1) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l2 = ($__bloodpdfEngineG0 - 3344) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
F842::run(($l2 + 216) & 0xFFFFFFFF);
if (($addr = $l1 + 3028) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l2 + 3244, $t0);
do {
$t1 = __loadI64((($l1 + 1960) & 0xFFFFFFFF));
$t2 = ($t1 === 0);
if ($t2) { break 1; }
if (($addr = $l1 + 1968) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t3 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 208, $t3);
if (($addr = $l1 + 1960) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t4 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 200, $t4);
if (($addr = $l1 + 1952) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t5 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 192, $t5);
F994::run(($l2 + 192) & 0xFFFFFFFF);
if (($addr = $l2 + 2168) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t6 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l2 + 2176) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t7 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l2 + 2184) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t8 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F344::run($t6, $t7, $t8);
if (($addr = $l2 + 208) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t9 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 2184, $t9);
if (($addr = $l2 + 200) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t10 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 2176, $t10);
if (($addr = $l2 + 192) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t11 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 2168, $t11);
} while (false);
if (($addr = $l1 + 2808) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t12 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
__storeF64($l2 + 3024, $t12);
if (($addr = $l1 + 3012) < 0 || $addr + 2 > $__bloodpdfEngineN) __oob($addr);
$t13 = \unpack('v', $__bloodpdfEngineM, $addr)[1];
__storeI3216($l2 + 3228, $t13);
if (($addr = $l1 + 2952) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t14 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
__storeF64($l2 + 3168, $t14);
if (($addr = $l1 + 2960) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t15 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
__storeF64($l2 + 3176, $t15);
if (($addr = $l1 + 3101) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t16 = \ord($__bloodpdfEngineM[$addr]);
__storeI328($l2 + 3317, $t16);
if (($addr = $l1 + 3102) < 0 || $addr + 2 > $__bloodpdfEngineN) __oob($addr);
$t17 = \unpack('v', $__bloodpdfEngineM, $addr)[1];
__storeI3216($l2 + 3318, $t17);
if (($addr = $l1 + 2816) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t18 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
__storeF64($l2 + 3032, $t18);
if (($addr = $l1 + 3049) < 0 || $addr + 2 > $__bloodpdfEngineN) __oob($addr);
$t19 = \unpack('v', $__bloodpdfEngineM, $addr)[1];
__storeI3216($l2 + 3265, $t19);
if (($addr = $l1 + 3051) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t20 = \ord($__bloodpdfEngineM[$addr]);
__storeI328($l2 + 3267, $t20);
if (($addr = $l1 + 2824) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t21 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
__storeF64($l2 + 3040, $t21);
if (($addr = $l1 + 2832) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t22 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
__storeF64($l2 + 3048, $t22);
if (($addr = $l1 + 3052) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t23 = \ord($__bloodpdfEngineM[$addr]);
__storeI328($l2 + 3268, $t23);
if (($addr = $l1 + 3098) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t24 = \ord($__bloodpdfEngineM[$addr]);
__storeI328($l2 + 3314, $t24);
if (($addr = $l1 + 3053) < 0 || $addr + 2 > $__bloodpdfEngineN) __oob($addr);
$t25 = \unpack('v', $__bloodpdfEngineM, $addr)[1];
__storeI3216($l2 + 3269, $t25);
if (($addr = $l1 + 2840) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t26 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
__storeF64($l2 + 3056, $t26);
if (($addr = $l1 + 2968) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t27 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
__storeF64($l2 + 3184, $t27);
if (($addr = $l1 + 3121) < 0 || $addr + 2 > $__bloodpdfEngineN) __oob($addr);
$t28 = \unpack('v', $__bloodpdfEngineM, $addr)[1];
__storeI3216($l2 + 3337, $t28);
if (($addr = $l1 + 3123) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t29 = \ord($__bloodpdfEngineM[$addr]);
__storeI328($l2 + 3339, $t29);
do {
$t30 = __loadI64((($l1 + 2656) & 0xFFFFFFFF));
$t31 = ($t30 === 0);
if ($t31) { break 1; }
if (($addr = $l1 + 2664) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t32 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 184, $t32);
if (($addr = $l1 + 2656) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t33 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 176, $t33);
if (($addr = $l1 + 2648) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t34 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 168, $t34);
F995::run(($l2 + 168) & 0xFFFFFFFF);
$l3 = ($l2 + 2864) & 0xFFFFFFFF;
do {
if (($addr = $l2 + 2880) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t35 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t36 = ($t35 === 0);
if ($t36) { break 1; }
$t37 = __loadI6432U($l2 + 2864);
F85::run($t37);
} while (false);
if (($addr = $l2 + 184) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t38 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l3 + 16, $t38);
if (($addr = $l2 + 176) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t39 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l3 + 8, $t39);
if (($addr = $l2 + 168) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t40 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l3, $t40);
} while (false);
do {
$t41 = __loadI64((($l1 + 2680) & 0xFFFFFFFF));
$t42 = ($t41 === 0);
if ($t42) { break 1; }
if (($addr = $l1 + 2688) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t43 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 160, $t43);
if (($addr = $l1 + 2680) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t44 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 152, $t44);
if (($addr = $l1 + 2672) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t45 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 144, $t45);
F996::run(($l2 + 144) & 0xFFFFFFFF);
if (($addr = $l2 + 2888) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t46 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l2 + 2896) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t47 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l2 + 2904) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t48 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F997::run($t46, $t47, $t48);
if (($addr = $l2 + 160) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t49 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 2904, $t49);
if (($addr = $l2 + 152) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t50 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 2896, $t50);
if (($addr = $l2 + 144) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t51 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 2888, $t51);
} while (false);
if (($addr = $l1 + 3055) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t52 = \ord($__bloodpdfEngineM[$addr]);
__storeI328($l2 + 3271, $t52);
if (($addr = $l1 + 2848) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t53 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
__storeF64($l2 + 3064, $t53);
if (($addr = $l1 + 3056) < 0 || $addr + 2 > $__bloodpdfEngineN) __oob($addr);
$t54 = \unpack('v', $__bloodpdfEngineM, $addr)[1];
__storeI3216($l2 + 3272, $t54);
if (($addr = $l1 + 2288) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t55 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 2504, $t55);
if (($addr = $l1 + 2296) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t56 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 2512, $t56);
if (($addr = $l1 + 2304) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t57 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 2520, $t57);
if (($addr = $l1 + 3041) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t58 = \ord($__bloodpdfEngineM[$addr]);
__storeI328($l2 + 3257, $t58);
if (($addr = $l1 + 3104) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t59 = \ord($__bloodpdfEngineM[$addr]);
__storeI328($l2 + 3320, $t59);
do {
$t60 = __loadI64((($l1 + 2328) & 0xFFFFFFFF));
$l4 = $t60;
$t61 = __loadI64((($l1 + 2320) & 0xFFFFFFFF));
$t62 = (((($l4 < -6917529027641081856)) ? (((($l4 >> 56) & 255)) & 31) : $t61) === 0);
if ($t62) { break 1; }
if (($addr = $l1 + 2328) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t63 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l4 = $t63;
__storeI64($l2 + 136, $l4);
if (($addr = $l1 + 2320) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t64 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 128, $t64);
if (($addr = $l1 + 2312) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t65 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 120, $t65);
do {
do {
$t66 = ($l4 > 0);
if ($t66) { break 1; }
$t67 = ($l4 !== -5764607523034234880);
if ($t67) { break 2; }
} while (false);
F73::run(($l2 + 120) & 0xFFFFFFFF);
} while (false);
$l3 = ($l2 + 2528) & 0xFFFFFFFF;
do {
if (($addr = $l2 + 2544) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t68 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t69 = ($t68 < 1);
if ($t69) { break 1; }
F64::run($l3);
} while (false);
if (($addr = $l2 + 136) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t70 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l3 + 16, $t70);
if (($addr = $l2 + 128) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t71 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l3 + 8, $t71);
if (($addr = $l2 + 120) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t72 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l3, $t72);
} while (false);
do {
$t73 = __loadI64((($l1 + 2352) & 0xFFFFFFFF));
$l4 = $t73;
$t74 = __loadI64((($l1 + 2344) & 0xFFFFFFFF));
$t75 = (((($l4 < -6917529027641081856)) ? (((($l4 >> 56) & 255)) & 31) : $t74) === 0);
if ($t75) { break 1; }
if (($addr = $l1 + 2352) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t76 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l4 = $t76;
__storeI64($l2 + 112, $l4);
if (($addr = $l1 + 2344) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t77 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 104, $t77);
if (($addr = $l1 + 2336) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t78 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 96, $t78);
do {
do {
$t79 = ($l4 > 0);
if ($t79) { break 1; }
$t80 = ($l4 !== -5764607523034234880);
if ($t80) { break 2; }
} while (false);
F73::run(($l2 + 96) & 0xFFFFFFFF);
} while (false);
$l3 = ($l2 + 2552) & 0xFFFFFFFF;
do {
if (($addr = $l2 + 2568) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t81 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t82 = ($t81 < 1);
if ($t82) { break 1; }
F64::run($l3);
} while (false);
if (($addr = $l2 + 112) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t83 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l3 + 16, $t83);
if (($addr = $l2 + 104) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t84 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l3 + 8, $t84);
if (($addr = $l2 + 96) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t85 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l3, $t85);
} while (false);
if (($addr = $l1 + 3094) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t86 = \ord($__bloodpdfEngineM[$addr]);
__storeI328($l2 + 3310, $t86);
if (($addr = $l1 + 3068) < 0 || $addr + 2 > $__bloodpdfEngineN) __oob($addr);
$t87 = \unpack('v', $__bloodpdfEngineM, $addr)[1];
__storeI3216($l2 + 3284, $t87);
do {
$t88 = __loadI64((($l1 + 1992) & 0xFFFFFFFF));
$l4 = $t88;
$t89 = __loadI64((($l1 + 1984) & 0xFFFFFFFF));
$t90 = (((($l4 < -6917529027641081856)) ? (((($l4 >> 56) & 255)) & 31) : $t89) === 0);
if ($t90) { break 1; }
if (($addr = $l1 + 1992) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t91 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l4 = $t91;
__storeI64($l2 + 88, $l4);
if (($addr = $l1 + 1984) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t92 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 80, $t92);
if (($addr = $l1 + 1976) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t93 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 72, $t93);
do {
do {
$t94 = ($l4 > 0);
if ($t94) { break 1; }
$t95 = ($l4 !== -5764607523034234880);
if ($t95) { break 2; }
} while (false);
F73::run(($l2 + 72) & 0xFFFFFFFF);
} while (false);
$l3 = ($l2 + 2192) & 0xFFFFFFFF;
do {
if (($addr = $l2 + 2208) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t96 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t97 = ($t96 < 1);
if ($t97) { break 1; }
F64::run($l3);
} while (false);
if (($addr = $l2 + 88) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t98 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l3 + 16, $t98);
if (($addr = $l2 + 80) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t99 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l3 + 8, $t99);
if (($addr = $l2 + 72) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t100 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l3, $t100);
} while (false);
do {
$t101 = __loadI64((($l1 + 2640) & 0xFFFFFFFF));
$l4 = $t101;
$t102 = __loadI64((($l1 + 2632) & 0xFFFFFFFF));
$t103 = (((($l4 < -6917529027641081856)) ? (((($l4 >> 56) & 255)) & 31) : $t102) === 0);
if ($t103) { break 1; }
if (($addr = $l1 + 2640) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t104 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l4 = $t104;
__storeI64($l2 + 64, $l4);
if (($addr = $l1 + 2632) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t105 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 56, $t105);
if (($addr = $l1 + 2624) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t106 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 48, $t106);
do {
do {
$t107 = ($l4 > 0);
if ($t107) { break 1; }
$t108 = ($l4 !== -5764607523034234880);
if ($t108) { break 2; }
} while (false);
F73::run(($l2 + 48) & 0xFFFFFFFF);
} while (false);
$l3 = ($l2 + 2840) & 0xFFFFFFFF;
do {
if (($addr = $l2 + 2856) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t109 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t110 = ($t109 < 1);
if ($t110) { break 1; }
F64::run($l3);
} while (false);
if (($addr = $l2 + 64) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t111 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l3 + 16, $t111);
if (($addr = $l2 + 56) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t112 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l3 + 8, $t112);
if (($addr = $l2 + 48) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t113 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l3, $t113);
} while (false);
do {
$t114 = __loadI64((($l1 + 2016) & 0xFFFFFFFF));
$l4 = $t114;
$t115 = __loadI64((($l1 + 2008) & 0xFFFFFFFF));
$t116 = (((($l4 < -6917529027641081856)) ? (((($l4 >> 56) & 255)) & 31) : $t115) === 0);
if ($t116) { break 1; }
if (($addr = $l1 + 2016) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t117 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l4 = $t117;
__storeI64($l2 + 40, $l4);
if (($addr = $l1 + 2008) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t118 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 32, $t118);
if (($addr = $l1 + 2000) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t119 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 24, $t119);
do {
do {
$t120 = ($l4 > 0);
if ($t120) { break 1; }
$t121 = ($l4 !== -5764607523034234880);
if ($t121) { break 2; }
} while (false);
F73::run(($l2 + 24) & 0xFFFFFFFF);
} while (false);
$l3 = ($l2 + 2216) & 0xFFFFFFFF;
do {
if (($addr = $l2 + 2232) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t122 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t123 = ($t122 < 1);
if ($t123) { break 1; }
F64::run($l3);
} while (false);
if (($addr = $l2 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t124 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l3 + 16, $t124);
if (($addr = $l2 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t125 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l3 + 8, $t125);
if (($addr = $l2 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t126 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l3, $t126);
} while (false);
if (($addr = $l1 + 3119) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t127 = \ord($__bloodpdfEngineM[$addr]);
__storeI328($l2 + 3335, $t127);
if (($addr = $l1 + 3014) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t128 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l2 + 3230, $t128);
if (($addr = $l1 + 3018) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t129 = \ord($__bloodpdfEngineM[$addr]);
__storeI328($l2 + 3234, $t129);
if (($addr = $l1 + 3079) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t130 = \ord($__bloodpdfEngineM[$addr]);
__storeI328($l2 + 3295, $t130);
if (($addr = $l1 + 2904) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t131 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
__storeF64($l2 + 3120, $t131);
if (($addr = $l1 + 2912) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t132 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
__storeF64($l2 + 3128, $t132);
if (($addr = $l1 + 3081) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t133 = \ord($__bloodpdfEngineM[$addr]);
__storeI328($l2 + 3297, $t133);
if (($addr = $l1 + 2996) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t134 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 3212, $t134);
if (($addr = $l1 + 3062) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t135 = \ord($__bloodpdfEngineM[$addr]);
__storeI328($l2 + 3278, $t135);
if (($addr = $l1 + 3063) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t136 = \ord($__bloodpdfEngineM[$addr]);
__storeI328($l2 + 3279, $t136);
if (($addr = $l1 + 3064) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t137 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l2 + 3280, $t137);
if (($addr = $l1 + 3107) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t138 = \ord($__bloodpdfEngineM[$addr]);
__storeI328($l2 + 3323, $t138);
do {
$t139 = __loadI64((($l1 + 2464) & 0xFFFFFFFF));
$t140 = ($t139 === 0);
if ($t140) { break 1; }
if (($addr = $l1 + 2472) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t141 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 16, $t141);
if (($addr = $l1 + 2464) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t142 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 8, $t142);
if (($addr = $l1 + 2456) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t143 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2, $t143);
F994::run($l2);
if (($addr = $l2 + 2672) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t144 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l2 + 2680) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t145 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l2 + 2688) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t146 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F344::run($t144, $t145, $t146);
if (($addr = $l2 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t147 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 2688, $t147);
if (($addr = $l2 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t148 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 2680, $t148);
if (($addr = $l2) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t149 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 2672, $t149);
} while (false);
__copy($__bloodpdfEngineM, $l0, ($l2 + 216) & 0xFFFFFFFF, 3128);
$__bloodpdfEngineG0 = ($l2 + 3344) & 0xFFFFFFFF;
}
}
