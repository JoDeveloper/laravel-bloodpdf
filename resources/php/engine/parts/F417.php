<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F417 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l13 = 0;
$l14 = 0;
$l15 = 0;
$l16 = 0;
$l17 = 0;
$l18 = 0;
$l19 = 0;
$l20 = 0;
$l21 = 0;
$l22 = 0;
$l23 = 0;
$l24 = 0;
$l25 = 0;
$l26 = 0;
$l27 = 0;
$l28 = 0;
$l29 = 0;
$l30 = 0;
$l31 = 0;
$l32 = 0;
$l33 = 0;
$l34 = 0;
$l35 = 0;
$l36 = 0;
$l37 = 0;
$l38 = 0;
$l39 = 0;
$l40 = 0;
$l41 = 0;
$l42 = 0;
$l43 = 0;
$l44 = 0.0;
$l9 = ($__bloodpdfEngineG0 - 1488) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l9;
if ((!(((F97::run($l0)) ^ \PHP_INT_MIN) < (16777217 ^ \PHP_INT_MIN)))) { goto B43; }
if (((namespace\__loadI328U($l0 + 867)))) { goto B47; }
F396::run(($l9 + 632) & 0xFFFFFFFF, $l0, $l2, $l3, $l4, $l7, $l8);
F2623::run(($l9 + 632) & 0xFFFFFFFF);
B47:
$t4 = F97::run($l0);
if ((((16777216 ^ \PHP_INT_MIN) < ($t4 ^ \PHP_INT_MIN)))) { goto B43; }
namespace\__copy($__bloodpdfEngineM, ($l9 + 488) & 0xFFFFFFFF, $l1, 144);
F320::run(($l9 + 488) & 0xFFFFFFFF);
$l3 = (namespace\__loadI64($l0 + 496));
$l10 = (namespace\__loadI328U($l0 + 560));
namespace\f65(($l9 + 232) & 0xFFFFFFFF, ($l0 + 512) & 0xFFFFFFFF);
$l8 = (namespace\__loadI64($l9 + 248));
namespace\__storeI64($l9 + 960, $l8);
$l11 = (namespace\__loadI64($l9 + 240));
namespace\__storeI64($l9 + 952, $l11);
namespace\__storeI32($l9 + 948, (namespace\__loadI32($l9 + 236)));
$l2 = (namespace\__loadI32($l9 + 232));
namespace\__storeI32($l9 + 944, $l2);
$l7 = (int)((((($l10 + 4294967295) & 0xFFFFFFFF) & 255) < 3));
$l4 = (int)(($l3 === 0));
$l1 = (int)(($l8 < -6917529027641081856));
if ((namespace\__ltu64(18, (($l1) ? (((($l8 >> 56) & 255)) & 31) : $l11)))) { goto B79; }
$l2 = 1061869;
$l3 = 20;
$l12 = 1061890;
$l13 = 0;
$l14 = 17;
if ((($l8 < 1))) { goto B78; }
namespace\f64(($l9 + 944) & 0xFFFFFFFF);
goto B78;
B79:
if (((((((namespace\__loadI328U((($l1) ? (($l9 + 944) & 0xFFFFFFFF) : $l2))) + 4294967248) & 0xFFFFFFFF) & 255) > 9))) { goto B94; }
$l1 = (($l8 < -6917529027641081856)) ? (($l9 + 944) & 0xFFFFFFFF) : $l2;
if (((((((namespace\__loadI328U((($l1 + 1) & 0xFFFFFFFF))) + 4294967248) & 0xFFFFFFFF) & 255) > 9))) { goto B94; }
if (((((((namespace\__loadI328U((($l1 + 2) & 0xFFFFFFFF))) + 4294967248) & 0xFFFFFFFF) & 255) > 9))) { goto B94; }
$l1 = (int)(($l8 < -6917529027641081856));
if (((((((namespace\__loadI328U((((($l1) ? (($l9 + 944) & 0xFFFFFFFF) : $l2) + 3) & 0xFFFFFFFF))) + 4294967248) & 0xFFFFFFFF) & 255) > 9))) { goto B94; }
if ((((namespace\__loadI328U((($l1) ? ((($l9 + 944) & 0xFFFFFFFF) | 4) : (($l2 + 4) & 0xFFFFFFFF)))) !== 45))) { goto B94; }
$l15 = (($l9 + 944) & 0xFFFFFFFF) | 5;
$l1 = (int)(($l8 < -6917529027641081856));
if (((((((namespace\__loadI328U((($l1) ? $l15 : (($l2 + 5) & 0xFFFFFFFF)))) + 4294967248) & 0xFFFFFFFF) & 255) > 9))) { goto B94; }
$l16 = (($l9 + 944) & 0xFFFFFFFF) | 6;
if (((((((namespace\__loadI328U((($l1) ? $l16 : (($l2 + 6) & 0xFFFFFFFF)))) + 4294967248) & 0xFFFFFFFF) & 255) > 9))) { goto B94; }
$l1 = (int)(($l8 < -6917529027641081856));
if ((((namespace\__loadI328U((((($l1) ? (($l9 + 944) & 0xFFFFFFFF) : $l2) + 7) & 0xFFFFFFFF))) !== 45))) { goto B94; }
$l17 = ($l9 + 952) & 0xFFFFFFFF;
if (((((((namespace\__loadI328U((($l1) ? $l17 : (($l2 + 8) & 0xFFFFFFFF)))) + 4294967248) & 0xFFFFFFFF) & 255) > 9))) { goto B94; }
$l12 = ((($l9 + 944) & 0xFFFFFFFF) + 9) & 0xFFFFFFFF;
$l1 = (int)(($l8 < -6917529027641081856));
if (((((((namespace\__loadI328U((($l1) ? $l12 : (($l2 + 9) & 0xFFFFFFFF)))) + 4294967248) & 0xFFFFFFFF) & 255) > 9))) { goto B94; }
$l1 = (namespace\__loadI328U((((($l1) ? (($l9 + 944) & 0xFFFFFFFF) : $l2) + 10) & 0xFFFFFFFF)));
if ((($l1 === 32))) { goto B134; }
if ((($l1 === 116))) { goto B134; }
if ((($l1 !== 84))) { goto B94; }
B134:
$l18 = ((($l9 + 944) & 0xFFFFFFFF) + 11) & 0xFFFFFFFF;
$l1 = (int)(($l8 < -6917529027641081856));
if (((((((namespace\__loadI328U((($l1) ? $l18 : (($l2 + 11) & 0xFFFFFFFF)))) + 4294967248) & 0xFFFFFFFF) & 255) > 9))) { goto B94; }
$l19 = ((($l9 + 944) & 0xFFFFFFFF) + 12) & 0xFFFFFFFF;
if (((((((namespace\__loadI328U((($l1) ? $l19 : (($l2 + 12) & 0xFFFFFFFF)))) + 4294967248) & 0xFFFFFFFF) & 255) > 9))) { goto B94; }
$l1 = (int)(($l8 < -6917529027641081856));
if ((((namespace\__loadI328U((((($l1) ? (($l9 + 944) & 0xFFFFFFFF) : $l2) + 13) & 0xFFFFFFFF))) !== 58))) { goto B94; }
$l20 = ((($l9 + 944) & 0xFFFFFFFF) + 14) & 0xFFFFFFFF;
if (((((((namespace\__loadI328U((($l1) ? $l20 : (($l2 + 14) & 0xFFFFFFFF)))) + 4294967248) & 0xFFFFFFFF) & 255) > 9))) { goto B94; }
$l21 = ((($l9 + 944) & 0xFFFFFFFF) + 15) & 0xFFFFFFFF;
$l1 = (int)(($l8 < -6917529027641081856));
if (((((((namespace\__loadI328U((($l1) ? $l21 : (($l2 + 15) & 0xFFFFFFFF)))) + 4294967248) & 0xFFFFFFFF) & 255) > 9))) { goto B94; }
if ((((namespace\__loadI328U((($l1) ? (($l9 + 960) & 0xFFFFFFFF) : (($l2 + 16) & 0xFFFFFFFF)))) !== 58))) { goto B94; }
$l1 = ((($l9 + 944) & 0xFFFFFFFF) + 17) & 0xFFFFFFFF;
$l22 = (int)(($l8 < -6917529027641081856));
if (((((((namespace\__loadI328U((($l22) ? $l1 : (($l2 + 17) & 0xFFFFFFFF)))) + 4294967248) & 0xFFFFFFFF) & 255) > 9))) { goto B94; }
$l23 = ((($l9 + 944) & 0xFFFFFFFF) + 18) & 0xFFFFFFFF;
if (((((((namespace\__loadI328U((($l22) ? $l23 : (($l2 + 18) & 0xFFFFFFFF)))) + 4294967248) & 0xFFFFFFFF) & 255) < 10))) { goto B93; }
B94:
$l2 = 1061869;
$l3 = 20;
$l12 = 1061890;
$l13 = 0;
$l14 = 17;
if ((($l8 < 1))) { goto B78; }
namespace\f64(($l9 + 944) & 0xFFFFFFFF);
goto B78;
B93:
namespace\f93(($l9 + 752) & 0xFFFFFFFF, 28);
namespace\f93(($l9 + 728) & 0xFFFFFFFF, 28);
namespace\f94(($l9 + 728) & 0xFFFFFFFF, 1088233, 2);
$l2 = 0;
$l8 = 4;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l8 === 0))) { goto B194; }
$t56 = namespace\__loadI32($l9 + 944);
$t58 = namespace\__loadI328U(((((((namespace\__loadI64($l9 + 960)) < -6917529027641081856)) ? (($l9 + 944) & 0xFFFFFFFF) : $t56) + $l2) & 0xFFFFFFFF));
namespace\f95(($l9 + 752) & 0xFFFFFFFF, $t58);
$t59 = namespace\__loadI32($l9 + 944);
$t61 = namespace\__loadI328U(((((((namespace\__loadI64($l9 + 960)) < -6917529027641081856)) ? (($l9 + 944) & 0xFFFFFFFF) : $t59) + $l2) & 0xFFFFFFFF));
namespace\f95(($l9 + 728) & 0xFFFFFFFF, $t61);
$l8 = (\is_int($v64 = $l8 + -1) ? $v64 : namespace\__add64($l8, -1));
$l2 = ($l2 + 1) & 0xFFFFFFFF;
continue 1;
}
B194:
namespace\f95(($l9 + 752) & 0xFFFFFFFF, 45);
$t62 = namespace\__loadI32($l9 + 944);
$t64 = namespace\__loadI328U(((((namespace\__loadI64($l9 + 960)) < -6917529027641081856)) ? $l15 : (($t62 + 5) & 0xFFFFFFFF)));
namespace\f95(($l9 + 752) & 0xFFFFFFFF, $t64);
$t65 = namespace\__loadI32($l9 + 944);
$t67 = namespace\__loadI328U(((((namespace\__loadI64($l9 + 960)) < -6917529027641081856)) ? $l16 : (($t65 + 6) & 0xFFFFFFFF)));
namespace\f95(($l9 + 752) & 0xFFFFFFFF, $t67);
$t68 = namespace\__loadI32($l9 + 944);
$t70 = namespace\__loadI328U(((((namespace\__loadI64($l9 + 960)) < -6917529027641081856)) ? $l15 : (($t68 + 5) & 0xFFFFFFFF)));
namespace\f95(($l9 + 728) & 0xFFFFFFFF, $t70);
$t71 = namespace\__loadI32($l9 + 944);
$t73 = namespace\__loadI328U(((((namespace\__loadI64($l9 + 960)) < -6917529027641081856)) ? $l16 : (($t71 + 6) & 0xFFFFFFFF)));
namespace\f95(($l9 + 728) & 0xFFFFFFFF, $t73);
namespace\f95(($l9 + 752) & 0xFFFFFFFF, 45);
$t74 = namespace\__loadI32($l9 + 944);
$t76 = namespace\__loadI328U(((((namespace\__loadI64($l9 + 960)) < -6917529027641081856)) ? $l17 : (($t74 + 8) & 0xFFFFFFFF)));
namespace\f95(($l9 + 752) & 0xFFFFFFFF, $t76);
$t77 = namespace\__loadI32($l9 + 944);
$t79 = namespace\__loadI328U(((((namespace\__loadI64($l9 + 960)) < -6917529027641081856)) ? $l12 : (($t77 + 9) & 0xFFFFFFFF)));
namespace\f95(($l9 + 752) & 0xFFFFFFFF, $t79);
$t80 = namespace\__loadI32($l9 + 944);
$t82 = namespace\__loadI328U(((((namespace\__loadI64($l9 + 960)) < -6917529027641081856)) ? $l17 : (($t80 + 8) & 0xFFFFFFFF)));
namespace\f95(($l9 + 728) & 0xFFFFFFFF, $t82);
$t83 = namespace\__loadI32($l9 + 944);
$t85 = namespace\__loadI328U(((((namespace\__loadI64($l9 + 960)) < -6917529027641081856)) ? $l12 : (($t83 + 9) & 0xFFFFFFFF)));
namespace\f95(($l9 + 728) & 0xFFFFFFFF, $t85);
namespace\f95(($l9 + 752) & 0xFFFFFFFF, 84);
$t86 = namespace\__loadI32($l9 + 944);
$t88 = namespace\__loadI328U(((((namespace\__loadI64($l9 + 960)) < -6917529027641081856)) ? $l18 : (($t86 + 11) & 0xFFFFFFFF)));
namespace\f95(($l9 + 752) & 0xFFFFFFFF, $t88);
$t89 = namespace\__loadI32($l9 + 944);
$t91 = namespace\__loadI328U(((((namespace\__loadI64($l9 + 960)) < -6917529027641081856)) ? $l19 : (($t89 + 12) & 0xFFFFFFFF)));
namespace\f95(($l9 + 752) & 0xFFFFFFFF, $t91);
$t92 = namespace\__loadI32($l9 + 944);
$t94 = namespace\__loadI328U(((((namespace\__loadI64($l9 + 960)) < -6917529027641081856)) ? $l18 : (($t92 + 11) & 0xFFFFFFFF)));
namespace\f95(($l9 + 728) & 0xFFFFFFFF, $t94);
$t95 = namespace\__loadI32($l9 + 944);
$t97 = namespace\__loadI328U(((((namespace\__loadI64($l9 + 960)) < -6917529027641081856)) ? $l19 : (($t95 + 12) & 0xFFFFFFFF)));
namespace\f95(($l9 + 728) & 0xFFFFFFFF, $t97);
namespace\f95(($l9 + 752) & 0xFFFFFFFF, 58);
$t98 = namespace\__loadI32($l9 + 944);
$t100 = namespace\__loadI328U(((((namespace\__loadI64($l9 + 960)) < -6917529027641081856)) ? $l20 : (($t98 + 14) & 0xFFFFFFFF)));
namespace\f95(($l9 + 752) & 0xFFFFFFFF, $t100);
$t101 = namespace\__loadI32($l9 + 944);
$t103 = namespace\__loadI328U(((((namespace\__loadI64($l9 + 960)) < -6917529027641081856)) ? $l21 : (($t101 + 15) & 0xFFFFFFFF)));
namespace\f95(($l9 + 752) & 0xFFFFFFFF, $t103);
$t104 = namespace\__loadI32($l9 + 944);
$t106 = namespace\__loadI328U(((((namespace\__loadI64($l9 + 960)) < -6917529027641081856)) ? $l20 : (($t104 + 14) & 0xFFFFFFFF)));
namespace\f95(($l9 + 728) & 0xFFFFFFFF, $t106);
$t107 = namespace\__loadI32($l9 + 944);
$t109 = namespace\__loadI328U(((((namespace\__loadI64($l9 + 960)) < -6917529027641081856)) ? $l21 : (($t107 + 15) & 0xFFFFFFFF)));
namespace\f95(($l9 + 728) & 0xFFFFFFFF, $t109);
namespace\f95(($l9 + 752) & 0xFFFFFFFF, 58);
$t110 = namespace\__loadI32($l9 + 944);
$t112 = namespace\__loadI328U(((((namespace\__loadI64($l9 + 960)) < -6917529027641081856)) ? $l1 : (($t110 + 17) & 0xFFFFFFFF)));
namespace\f95(($l9 + 752) & 0xFFFFFFFF, $t112);
$t113 = namespace\__loadI32($l9 + 944);
$t115 = namespace\__loadI328U(((((namespace\__loadI64($l9 + 960)) < -6917529027641081856)) ? $l23 : (($t113 + 18) & 0xFFFFFFFF)));
namespace\f95(($l9 + 752) & 0xFFFFFFFF, $t115);
$t116 = namespace\__loadI32($l9 + 944);
$t118 = namespace\__loadI328U(((((namespace\__loadI64($l9 + 960)) < -6917529027641081856)) ? $l1 : (($t116 + 17) & 0xFFFFFFFF)));
namespace\f95(($l9 + 728) & 0xFFFFFFFF, $t118);
$t119 = namespace\__loadI32($l9 + 944);
$t121 = namespace\__loadI328U(((((namespace\__loadI64($l9 + 960)) < -6917529027641081856)) ? $l23 : (($t119 + 18) & 0xFFFFFFFF)));
namespace\f95(($l9 + 728) & 0xFFFFFFFF, $t121);
$l8 = (namespace\__loadI64($l9 + 960));
$t123 = namespace\__loadI64($l9 + 952);
$l2 = (int)(($l8 < -6917529027641081856));
if ((namespace\__ltu64(24, (($l2) ? (((($l8 >> 56) & 255)) & 31) : $t123)))) { goto B300; }
if ((($l8 >= 1))) { goto B299; }
goto B298;
B300:
$l1 = (namespace\__loadI32($l9 + 944));
$l15 = (namespace\__loadI328U((((($l2) ? (($l9 + 944) & 0xFFFFFFFF) : $l1) + 19) & 0xFFFFFFFF)));
$t128 = ($l15 + 4294967253) & 0xFFFFFFFF;
if ($t128 === 0) { goto B312; } elseif ($t128 === 1) { goto B311; } elseif ($t128 === 2) { goto B312; } else { goto B311; }
B312:
$l16 = ((($l9 + 944) & 0xFFFFFFFF) + 20) & 0xFFFFFFFF;
$l2 = (int)(($l8 < -6917529027641081856));
if (((((((namespace\__loadI328U((($l2) ? $l16 : (($l1 + 20) & 0xFFFFFFFF)))) + 4294967248) & 0xFFFFFFFF) & 255) > 9))) { goto B324; }
$l17 = ((($l9 + 944) & 0xFFFFFFFF) + 21) & 0xFFFFFFFF;
if (((((((namespace\__loadI328U((($l2) ? $l17 : (($l1 + 21) & 0xFFFFFFFF)))) + 4294967248) & 0xFFFFFFFF) & 255) >= 10))) { goto B323; }
$l2 = (int)(($l8 < -6917529027641081856));
if ((((namespace\__loadI328U((((($l2) ? (($l9 + 944) & 0xFFFFFFFF) : $l1) + 22) & 0xFFFFFFFF))) !== 58))) { goto B322; }
$l12 = ((($l9 + 944) & 0xFFFFFFFF) + 23) & 0xFFFFFFFF;
if (((((((namespace\__loadI328U((($l2) ? $l12 : (($l1 + 23) & 0xFFFFFFFF)))) + 4294967248) & 0xFFFFFFFF) & 255) >= 10))) { goto B321; }
$l18 = ((($l9 + 944) & 0xFFFFFFFF) + 24) & 0xFFFFFFFF;
if (((((((namespace\__loadI328U(((($l8 < -6917529027641081856)) ? $l18 : (($l1 + 24) & 0xFFFFFFFF)))) + 4294967248) & 0xFFFFFFFF) & 255) >= 10))) { goto B320; }
namespace\f95(($l9 + 752) & 0xFFFFFFFF, $l15);
$t139 = namespace\__loadI32($l9 + 944);
$t141 = namespace\__loadI328U(((((namespace\__loadI64($l9 + 960)) < -6917529027641081856)) ? $l16 : (($t139 + 20) & 0xFFFFFFFF)));
namespace\f95(($l9 + 752) & 0xFFFFFFFF, $t141);
$t142 = namespace\__loadI32($l9 + 944);
$t144 = namespace\__loadI328U(((((namespace\__loadI64($l9 + 960)) < -6917529027641081856)) ? $l17 : (($t142 + 21) & 0xFFFFFFFF)));
namespace\f95(($l9 + 752) & 0xFFFFFFFF, $t144);
namespace\f95(($l9 + 752) & 0xFFFFFFFF, 58);
$t145 = namespace\__loadI32($l9 + 944);
$t147 = namespace\__loadI328U(((((namespace\__loadI64($l9 + 960)) < -6917529027641081856)) ? $l12 : (($t145 + 23) & 0xFFFFFFFF)));
namespace\f95(($l9 + 752) & 0xFFFFFFFF, $t147);
$t148 = namespace\__loadI32($l9 + 944);
$t150 = namespace\__loadI328U(((((namespace\__loadI64($l9 + 960)) < -6917529027641081856)) ? $l18 : (($t148 + 24) & 0xFFFFFFFF)));
namespace\f95(($l9 + 752) & 0xFFFFFFFF, $t150);
namespace\f95(($l9 + 728) & 0xFFFFFFFF, $l15);
$t151 = namespace\__loadI32($l9 + 944);
$t153 = namespace\__loadI328U(((((namespace\__loadI64($l9 + 960)) < -6917529027641081856)) ? $l16 : (($t151 + 20) & 0xFFFFFFFF)));
namespace\f95(($l9 + 728) & 0xFFFFFFFF, $t153);
$t154 = namespace\__loadI32($l9 + 944);
$t156 = namespace\__loadI328U(((((namespace\__loadI64($l9 + 960)) < -6917529027641081856)) ? $l17 : (($t154 + 21) & 0xFFFFFFFF)));
namespace\f95(($l9 + 728) & 0xFFFFFFFF, $t156);
$l2 = 39;
namespace\f95(($l9 + 728) & 0xFFFFFFFF, 39);
$t157 = namespace\__loadI32($l9 + 944);
$t159 = namespace\__loadI328U(((((namespace\__loadI64($l9 + 960)) < -6917529027641081856)) ? $l12 : (($t157 + 23) & 0xFFFFFFFF)));
namespace\f95(($l9 + 728) & 0xFFFFFFFF, $t159);
$t160 = namespace\__loadI32($l9 + 944);
$l8 = (namespace\__loadI64($l9 + 960));
$l1 = (namespace\__loadI328U(((($l8 < -6917529027641081856)) ? $l18 : (($t160 + 24) & 0xFFFFFFFF))));
if ((($l8 < 1))) { goto B384; }
namespace\f64(($l9 + 944) & 0xFFFFFFFF);
B384:
namespace\f95(($l9 + 728) & 0xFFFFFFFF, $l1);
goto B297;
B324:
if ((($l8 >= 1))) { goto B299; }
goto B298;
B323:
if ((($l8 >= 1))) { goto B299; }
goto B298;
B322:
if ((($l8 >= 1))) { goto B299; }
goto B298;
B321:
if ((($l8 >= 1))) { goto B299; }
goto B298;
B320:
if ((($l8 >= 1))) { goto B299; }
goto B298;
B311:
if ((($l8 < 1))) { goto B298; }
B299:
namespace\f64(($l9 + 944) & 0xFFFFFFFF);
B298:
$l2 = 90;
namespace\f95(($l9 + 752) & 0xFFFFFFFF, 90);
B297:
namespace\f95(($l9 + 728) & 0xFFFFFFFF, $l2);
F734::run(($l9 + 208) & 0xFFFFFFFF, ($l9 + 752) & 0xFFFFFFFF);
$l8 = (namespace\__loadI64($l9 + 224));
$l3 = (namespace\__loadI64($l9 + 216));
$l2 = (namespace\__loadI32($l9 + 208));
F734::run(($l9 + 184) & 0xFFFFFFFF, ($l9 + 728) & 0xFFFFFFFF);
$l13 = (namespace\__loadI64($l9 + 200));
$l14 = (namespace\__loadI64($l9 + 192));
$l12 = (namespace\__loadI32($l9 + 184));
goto B77;
B78:
$l8 = 0;
B77:
$l24 = $l4 | $l7;
namespace\__storeI64($l9 + 480, $l8);
namespace\__storeI64($l9 + 472, $l3);
$l25 = 0;
namespace\__storeI32($l9 + 468, 0);
namespace\__storeI32($l9 + 464, $l2);
namespace\__store24($l9 + 440, $l13, $l14, $l12);
$l26 = 0;
if (((($l10 & 255) === 0))) { goto B453; }
$l7 = (namespace\__loadI328U($l0 + 560));
$l2 = (namespace\__loadI32($l0 + 488));
$l3 = (namespace\__loadI64($l0 + 496));
namespace\__fill($__bloodpdfEngineM, ($l9 + 944) & 0xFFFFFFFF, 0, 56);
$l8 = (namespace\__loadI64($l9 + 600));
$t181 = namespace\__loadI64($l9 + 592);
$l4 = (int)(($l8 < -6917529027641081856));
$l11 = ($l4) ? (((($l8 >> 56) & 255)) & 31) : $t181;
if ((($l11 === 0))) { goto B464; }
namespace\__storeI64($l9 + 1424, $l11);
namespace\__storeI32($l9 + 1420, 0);
$l1 = (int)(($l8 === 0));
namespace\__storeI64($l9 + 1432, ($l1) ? 0 : -5764607523034234880);
$t183 = namespace\__loadI32($l9 + 584);
namespace\__storeI32($l9 + 1416, ($l4) ? (($l9 + 584) & 0xFFFFFFFF) : $t183);
if (($l1)) { goto B463; }
namespace\f115(($l9 + 1416) & 0xFFFFFFFF);
goto B463;
B464:
namespace\__store24($l9 + 1416, 0, 14, 1089070);
B463:
$l11 = (namespace\__loadI64($l9 + 1432));
$l8 = (namespace\__loadI64($l9 + 624));
$t187 = namespace\__loadI64($l9 + 616);
$l4 = (int)(($l8 < -6917529027641081856));
$l27 = ($l4) ? (((($l8 >> 56) & 255)) & 31) : $t187;
if ((($l27 === 0))) { goto B491; }
namespace\__storeI64($l9 + 1400, $l27);
namespace\__storeI32($l9 + 1396, 0);
$l1 = (int)(($l8 === 0));
namespace\__storeI64($l9 + 1408, ($l1) ? 0 : -5764607523034234880);
$t189 = namespace\__loadI32($l9 + 608);
namespace\__storeI32($l9 + 1392, ($l4) ? (($l9 + 608) & 0xFFFFFFFF) : $t189);
if (($l1)) { goto B490; }
namespace\f115(($l9 + 1392) & 0xFFFFFFFF);
goto B490;
B491:
namespace\__store24($l9 + 1392, 0, 27, 1090114);
B490:
$l8 = (namespace\__loadI64($l9 + 1408));
namespace\f93(($l9 + 1440) & 0xFFFFFFFF, 2048);
namespace\f94(($l9 + 1440) & 0xFFFFFFFF, 1091505, 17);
namespace\f95(($l9 + 1440) & 0xFFFFFFFF, 239);
namespace\f95(($l9 + 1440) & 0xFFFFFFFF, 187);
namespace\f95(($l9 + 1440) & 0xFFFFFFFF, 191);
namespace\f94(($l9 + 1440) & 0xFFFFFFFF, 1097672, 34);
namespace\f94(($l9 + 1440) & 0xFFFFFFFF, 1097750, 37);
namespace\f94(($l9 + 1440) & 0xFFFFFFFF, 1097852, 67);
namespace\f94(($l9 + 1440) & 0xFFFFFFFF, 1098219, 32);
namespace\f94(($l9 + 1440) & 0xFFFFFFFF, 1098067, 47);
namespace\f94(($l9 + 1440) & 0xFFFFFFFF, 1098115, 44);
namespace\f94(($l9 + 1440) & 0xFFFFFFFF, 1092082, 43);
$l4 = ($l7 + 4294967295) & 0xFFFFFFFF;
if (((($l4 & 255) > 5))) { goto B530; }
namespace\f94(($l9 + 1440) & 0xFFFFFFFF, 1092031, 50);
goto B529;
B530:
if (((($l7 & 255) !== 7))) { goto B529; }
namespace\f94(($l9 + 1440) & 0xFFFFFFFF, 1091978, 52);
B529:
namespace\f94(($l9 + 1440) & 0xFFFFFFFF, 1097986, 2);
$l27 = (namespace\__loadI64($l9 + 504));
$t195 = namespace\__loadI64($l9 + 496);
if (((((($l27 < -6917529027641081856)) ? (((($l27 >> 56) & 255)) & 31) : $t195) === 0))) { goto B542; }
namespace\f94(($l9 + 1440) & 0xFFFFFFFF, 1069065, 51);
F1048::run(($l9 + 1440) & 0xFFFFFFFF, ($l9 + 488) & 0xFFFFFFFF);
namespace\f94(($l9 + 1440) & 0xFFFFFFFF, 1097402, 31);
B542:
$l27 = (namespace\__loadI64($l9 + 528));
$t198 = namespace\__loadI64($l9 + 520);
if (((((($l27 < -6917529027641081856)) ? (((($l27 >> 56) & 255)) & 31) : $t198) === 0))) { goto B552; }
namespace\f94(($l9 + 1440) & 0xFFFFFFFF, 1068435, 32);
F1048::run(($l9 + 1440) & 0xFFFFFFFF, ($l9 + 512) & 0xFFFFFFFF);
namespace\f94(($l9 + 1440) & 0xFFFFFFFF, 1096215, 33);
B552:
$l27 = (namespace\__loadI64($l9 + 552));
$t201 = namespace\__loadI64($l9 + 544);
if (((((($l27 < -6917529027641081856)) ? (((($l27 >> 56) & 255)) & 31) : $t201) === 0))) { goto B562; }
namespace\f94(($l9 + 1440) & 0xFFFFFFFF, 1069007, 57);
F1048::run(($l9 + 1440) & 0xFFFFFFFF, ($l9 + 536) & 0xFFFFFFFF);
namespace\f94(($l9 + 1440) & 0xFFFFFFFF, 1096791, 37);
B562:
$l27 = (namespace\__loadI64($l9 + 576));
$t204 = namespace\__loadI64($l9 + 568);
if (((((($l27 < -6917529027641081856)) ? (((($l27 >> 56) & 255)) & 31) : $t204) === 0))) { goto B572; }
namespace\f94(($l9 + 1440) & 0xFFFFFFFF, 1068281, 17);
F1048::run(($l9 + 1440) & 0xFFFFFFFF, ($l9 + 560) & 0xFFFFFFFF);
namespace\f94(($l9 + 1440) & 0xFFFFFFFF, 1096141, 16);
B572:
namespace\f94(($l9 + 1440) & 0xFFFFFFFF, 1068323, 17);
F1048::run(($l9 + 1440) & 0xFFFFFFFF, ($l9 + 1392) & 0xFFFFFFFF);
if ((($l8 < 1))) { goto B584; }
namespace\f64(($l9 + 1392) & 0xFFFFFFFF);
B584:
namespace\f94(($l9 + 1440) & 0xFFFFFFFF, 1096249, 16);
namespace\f94(($l9 + 1440) & 0xFFFFFFFF, 1068364, 20);
F1048::run(($l9 + 1440) & 0xFFFFFFFF, ($l9 + 1416) & 0xFFFFFFFF);
if ((($l11 < 1))) { goto B592; }
namespace\f64(($l9 + 1416) & 0xFFFFFFFF);
B592:
namespace\f94(($l9 + 1440) & 0xFFFFFFFF, 1096884, 19);
namespace\f94(($l9 + 1440) & 0xFFFFFFFF, 1068518, 19);
F1048::run(($l9 + 1440) & 0xFFFFFFFF, ($l9 + 464) & 0xFFFFFFFF);
namespace\f94(($l9 + 1440) & 0xFFFFFFFF, 1096997, 18);
namespace\f94(($l9 + 1440) & 0xFFFFFFFF, 1068498, 19);
F1048::run(($l9 + 1440) & 0xFFFFFFFF, ($l9 + 464) & 0xFFFFFFFF);
namespace\f94(($l9 + 1440) & 0xFFFFFFFF, 1096978, 18);
$l4 = $l4 & 255;
if ((($l4 > 5))) { goto B605; }
namespace\f94(($l9 + 1440) & 0xFFFFFFFF, 1068181, 16);
F738::run(($l9 + 1440) & 0xFFFFFFFF, (($l4 < 3)) ? 2 : (((((($l7 + 4294967292) & 0xFFFFFFFF) & 255) < 3)) ? 3 : 0));
namespace\f94(($l9 + 1440) & 0xFFFFFFFF, 1096125, 15);
namespace\f94(($l9 + 1440) & 0xFFFFFFFF, 1068604, 23);
$t209 = namespace\__loadI32((($l4 << (2 & 31)) & 0xFFFFFFFF) + 1219576);
namespace\f94(($l9 + 1440) & 0xFFFFFFFF, $t209, 1);
namespace\f94(($l9 + 1440) & 0xFFFFFFFF, 1097434, 22);
goto B604;
B605:
if (((($l7 & 255) !== 7))) { goto B604; }
namespace\f94(($l9 + 1440) & 0xFFFFFFFF, 1096090, 34);
B604:
namespace\f94(($l9 + 1440) & 0xFFFFFFFF, 1096829, 21);
if (((((($l7 + 4294967292) & 0xFFFFFFFF) & 255) > 2))) { goto B623; }
$l28 = ($l24) ? 0 : $l3;
$l15 = ($l24) ? 1299584 : ((($l3 === 0)) ? 1299584 : $l2);
$l27 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l27 !== $l28))) { goto B635; }
$l4 = 0;
goto B629;
B635:
$l2 = ($l15 + (namespace\__mul32((($l27 & 0xFFFFFFFF)), 104))) & 0xFFFFFFFF;
$l8 = (namespace\__loadI64((($l2 + 16) & 0xFFFFFFFF)));
$t214 = namespace\__loadI64((($l2 + 8) & 0xFFFFFFFF));
$l7 = (int)(($l8 < -6917529027641081856));
$l11 = ($l7) ? (((($l8 >> 56) & 255)) & 31) : $t214;
$l8 = 0;
$t215 = namespace\__loadI32($l2);
$l1 = ($l7) ? $l2 : $t215;
$l7 = $l1;
$l3 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l11 === $l8))) { goto B652; }
$l8 = (\is_int($v64 = $l8 + 1) ? $v64 : namespace\__add64($l8, 1));
$l4 = (namespace\__loadI328U($l7));
$l3 = (($l4 === 92)) ? $l8 : ((($l4 === 47)) ? $l8 : $l3);
$l7 = ($l7 + 1) & 0xFFFFFFFF;
continue 1;
}
B652:
$l8 = (\is_int($v64 = $l11 - $l3) ? $v64 : namespace\__sub64($l11, $l3));
if (((($l11 ^ \PHP_INT_MIN) < ($l8 ^ \PHP_INT_MIN)))) { goto B632; }
$l27 = (\is_int($v64 = $l27 + 1) ? $v64 : namespace\__add64($l27, 1));
namespace\f93(($l9 + 920) & 0xFFFFFFFF, $l8);
$l8 = ((($l11 ^ \PHP_INT_MIN) < ($l8 ^ \PHP_INT_MIN))) ? 0 : $l8;
$l7 = ($l1 + (($l3 & 0xFFFFFFFF))) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l8 === 0))) { goto B672; }
$l4 = (namespace\__loadI328U($l7));
namespace\f95(($l9 + 920) & 0xFFFFFFFF, ((((($l4 + 4294967231) & 0xFFFFFFFF) & 255) < 26)) ? ($l4 | 32) : $l4);
$l8 = (\is_int($v64 = $l8 + -1) ? $v64 : namespace\__add64($l8, -1));
$l7 = ($l7 + 1) & 0xFFFFFFFF;
continue 1;
}
B672:
F734::run(($l9 + 160) & 0xFFFFFFFF, ($l9 + 920) & 0xFFFFFFFF);
$l7 = 0;
namespace\__storeI32($l9 + 1116, 0);
$l8 = (namespace\__loadI64($l9 + 176));
namespace\__storeI64($l9 + 1128, $l8);
$l3 = (namespace\__loadI64($l9 + 168));
namespace\__storeI64($l9 + 1120, $l3);
$l4 = (namespace\__loadI32($l9 + 160));
namespace\__storeI32($l9 + 1112, $l4);
$l1 = (int)(($l8 < -6917529027641081856));
$l3 = ($l1) ? (((($l8 >> 56) & 255)) & 31) : $l3;
$l29 = (\is_int($v64 = $l3 + -12) ? $v64 : namespace\__add64($l3, -12));
if ((!((1 ^ \PHP_INT_MIN) < ($l29 ^ \PHP_INT_MIN)))) { goto B700; }
if ((($l3 !== 19))) { goto B699; }
if (((namespace\f21(($l1) ? (($l9 + 1112) & 0xFFFFFFFF) : $l4, 1055960, 19)))) { goto B699; }
$l7 = 1;
if ((($l8 >= 1))) { goto B698; }
goto B697;
B700:
$t229 = ($l29 & 0xFFFFFFFF);
if ($t229 === 0) { goto B717; } elseif ($t229 === 1) { goto B716; } else { goto B717; }
B717:
if (((namespace\f21(($l1) ? (($l9 + 1112) & 0xFFFFFFFF) : $l4, 1055933, 12)))) { goto B699; }
$l7 = 1;
if ((($l8 >= 1))) { goto B698; }
goto B697;
B716:
$l7 = (int)(((namespace\f21(($l1) ? (($l9 + 1112) & 0xFFFFFFFF) : $l4, 1055946, 13)) === 0));
B699:
if ((($l8 < 1))) { goto B697; }
B698:
namespace\f64(($l9 + 1112) & 0xFFFFFFFF);
B697:
$t235 = namespace\__loadI32($l2 + 72);
$l8 = (namespace\__loadI64($l2 + 80));
$l1 = (($l8 === 0)) ? 1299584 : $t235;
$l4 = (F1965::run($l1, $l8, 1219552));
if (($l7)) { goto B743; }
if (((($l4 & 1) === 0))) { continue 1; }
B743:
break;
}
if (((((int)(($l11 === 0))) === 0))) { goto B751; }
namespace\__store24($l9 + 1256, 0, 12, 1055933);
goto B630;
B751:
$l3 = (namespace\__loadI64($l2 + 16));
namespace\__storeI64($l9 + 1272, $l3);
namespace\__storeI64($l9 + 1264, (namespace\__loadI64($l2 + 8)));
namespace\__storeI64($l9 + 1256, (namespace\__loadI64($l2)));
if ((($l3 > 0))) { goto B631; }
if ((($l3 === -5764607523034234880))) { goto B631; }
goto B630;
B632:
namespace\f45(375335545, 27);
namespace\__trap();
B631:
namespace\f115(($l9 + 1256) & 0xFFFFFFFF);
B630:
$l3 = 0;
F1803::run(($l9 + 144) & 0xFFFFFFFF, $l1, $l8, 1219168, 0);
$l11 = $l8;
if ((((namespace\__loadI64($l9 + 144)) !== 1))) { goto B781; }
$l3 = (namespace\__loadI64($l9 + 152));
$l11 = (\is_int($v64 = $l3 + 42) ? $v64 : namespace\__add64($l3, 42));
if (((($l11 ^ \PHP_INT_MIN) < ($l3 ^ \PHP_INT_MIN)))) { goto B451; }
F1803::run(($l9 + 128) & 0xFFFFFFFF, $l1, $l8, 1219192, $l11);
$t250 = namespace\__loadI64($l9 + 136);
$l11 = (((namespace\__loadI64($l9 + 128)) === 1)) ? $t250 : $l8;
B781:
if (((($l8 ^ \PHP_INT_MIN) < ($l11 ^ \PHP_INT_MIN)))) { goto B452; }
if (((($l11 ^ \PHP_INT_MIN) < ($l3 ^ \PHP_INT_MIN)))) { goto B452; }
$l4 = 1;
$l2 = ($l1 + (($l3 & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l3 = (\is_int($v64 = $l11 - $l3) ? $v64 : namespace\__sub64($l11, $l3));
if (((((F1965::run($l2, $l3, 1219264)) & 1) === 0))) { goto B801; }
$l8 = 9;
$l7 = 1062272;
goto B800;
B801:
if (((((F1965::run($l2, $l3, 1219312)) & 1) === 0))) { goto B811; }
$l8 = 7;
$l7 = 1061975;
goto B800;
B811:
$l8 = 8;
if (((((F1965::run($l2, $l3, 1219144)) & 1) === 0))) { goto B820; }
$l7 = 1061994;
goto B800;
B820:
if (((((F1965::run($l2, $l3, 1219240)) & 1) === 0))) { goto B827; }
$l8 = 5;
$l7 = 1062368;
goto B800;
B827:
if (((((F1965::run($l2, $l3, 1219216)) & 1) === 0))) { goto B835; }
$l7 = 1062337;
goto B800;
B835:
$l7 = 1089171;
if (((F1965::run($l2, $l3, 1219336)) & 1)) { goto B800; }
$t266 = F1965::run($l2, $l3, 1219120);
B800:
namespace\__storeI64($l9 + 1207, (namespace\__loadI64($l9 + 1272)));
namespace\__storeI64($l9 + 1199, (namespace\__loadI64($l9 + 1264)));
namespace\__storeI64($l9 + 1191, (namespace\__loadI64($l9 + 1256)));
B629:
namespace\__storeI328($l9 + 944, $l4);
namespace\__storeI64($l9 + 945, (namespace\__loadI64($l9 + 1184)));
namespace\__storeI64($l9 + 953, (namespace\__loadI64($l9 + 1192)));
namespace\__storeI64($l9 + 961, (namespace\__loadI64($l9 + 1200)));
namespace\__storeI64($l9 + 968, (namespace\__loadI64($l9 + 1207)));
namespace\__store24($l9 + 976, 0, $l8, $l7);
namespace\__copy($__bloodpdfEngineM, ($l9 + 1184) & 0xFFFFFFFF, ($l9 + 944) & 0xFFFFFFFF, 56);
F2624::run(($l9 + 1184) & 0xFFFFFFFF, ($l9 + 944) & 0xFFFFFFFF);
if ((((namespace\__loadI328U($l9 + 1184)) === 0))) { goto B623; }
$l7 = ($l9 + 976) & 0xFFFFFFFF;
$l8 = (namespace\__loadI64($l7));
namespace\__storeI64($l7, 0);
$l3 = (namespace\__loadI64($l7 + 8));
namespace\__storeI64($l7 + 8, 0);
$l11 = (namespace\__loadI64($l7 + 16));
namespace\__storeI64($l7 + 16, 0);
namespace\__storeI64($l9 + 1128, (namespace\__loadI64($l9 + 968)));
namespace\__storeI64($l9 + 1120, (namespace\__loadI64($l9 + 960)));
namespace\__storeI64($l9 + 1112, (namespace\__loadI64($l9 + 952)));
namespace\__storeI64($l9 + 952, 0);
namespace\__storeI64($l9 + 960, 0);
namespace\__storeI64($l9 + 968, 0);
namespace\__storeI64($l9 + 1256, $l8);
namespace\__storeI64($l9 + 1264, $l3);
namespace\__storeI64($l9 + 1272, $l11);
namespace\f94(($l9 + 1440) & 0xFFFFFFFF, 1098219, 32);
namespace\f94(($l9 + 1440) & 0xFFFFFFFF, 1098002, 64);
namespace\f94(($l9 + 1440) & 0xFFFFFFFF, 1098160, 58);
namespace\f94(($l9 + 1440) & 0xFFFFFFFF, 1097788, 63);
namespace\f94(($l9 + 1440) & 0xFFFFFFFF, 1096158, 27);
namespace\f94(($l9 + 1440) & 0xFFFFFFFF, 1096947, 14);
namespace\f94(($l9 + 1440) & 0xFFFFFFFF, 1097710, 39);
namespace\f94(($l9 + 1440) & 0xFFFFFFFF, 1097471, 76);
namespace\f94(($l9 + 1440) & 0xFFFFFFFF, 1097548, 110);
namespace\f94(($l9 + 1440) & 0xFFFFFFFF, 1096041, 48);
namespace\f94(($l9 + 1440) & 0xFFFFFFFF, 1095916, 28);
namespace\f94(($l9 + 1440) & 0xFFFFFFFF, 1096266, 17);
namespace\f94(($l9 + 1440) & 0xFFFFFFFF, 1097707, 42);
namespace\f94(($l9 + 1440) & 0xFFFFFFFF, 1097312, 65);
namespace\f94(($l9 + 1440) & 0xFFFFFFFF, 1097063, 63);
namespace\f94(($l9 + 1440) & 0xFFFFFFFF, 1095975, 65);
namespace\f94(($l9 + 1440) & 0xFFFFFFFF, 1096553, 100);
namespace\f94(($l9 + 1440) & 0xFFFFFFFF, 1096928, 18);
namespace\f94(($l9 + 1440) & 0xFFFFFFFF, 1097707, 42);
namespace\f94(($l9 + 1440) & 0xFFFFFFFF, 1097250, 61);
namespace\f94(($l9 + 1440) & 0xFFFFFFFF, 1097063, 63);
namespace\f94(($l9 + 1440) & 0xFFFFFFFF, 1095975, 65);
namespace\f94(($l9 + 1440) & 0xFFFFFFFF, 1096654, 136);
namespace\f94(($l9 + 1440) & 0xFFFFFFFF, 1096928, 18);
namespace\f94(($l9 + 1440) & 0xFFFFFFFF, 1097707, 42);
namespace\f94(($l9 + 1440) & 0xFFFFFFFF, 1097127, 56);
namespace\f94(($l9 + 1440) & 0xFFFFFFFF, 1097063, 63);
namespace\f94(($l9 + 1440) & 0xFFFFFFFF, 1095975, 65);
namespace\f94(($l9 + 1440) & 0xFFFFFFFF, 1096303, 135);
namespace\f94(($l9 + 1440) & 0xFFFFFFFF, 1096928, 18);
namespace\f94(($l9 + 1440) & 0xFFFFFFFF, 1097707, 42);
namespace\f94(($l9 + 1440) & 0xFFFFFFFF, 1097184, 65);
namespace\f94(($l9 + 1440) & 0xFFFFFFFF, 1097063, 63);
namespace\f94(($l9 + 1440) & 0xFFFFFFFF, 1095975, 65);
namespace\f94(($l9 + 1440) & 0xFFFFFFFF, 1096439, 113);
namespace\f94(($l9 + 1440) & 0xFFFFFFFF, 1096928, 18);
namespace\f94(($l9 + 1440) & 0xFFFFFFFF, 1096284, 18);
namespace\f94(($l9 + 1440) & 0xFFFFFFFF, 1095945, 29);
namespace\f94(($l9 + 1440) & 0xFFFFFFFF, 1096931, 15);
namespace\f94(($l9 + 1440) & 0xFFFFFFFF, 1096962, 15);
namespace\f94(($l9 + 1440) & 0xFFFFFFFF, 1096186, 28);
namespace\f94(($l9 + 1440) & 0xFFFFFFFF, 1096829, 21);
namespace\f94(($l9 + 1440) & 0xFFFFFFFF, 1098219, 32);
namespace\f94(($l9 + 1440) & 0xFFFFFFFF, 1097920, 68);
namespace\f94(($l9 + 1440) & 0xFFFFFFFF, 1097016, 46);
namespace\f94(($l9 + 1440) & 0xFFFFFFFF, 1068538, 24);
F1048::run(($l9 + 1440) & 0xFFFFFFFF, ($l9 + 1112) & 0xFFFFFFFF);
namespace\f94(($l9 + 1440) & 0xFFFFFFFF, 1097378, 23);
namespace\f94(($l9 + 1440) & 0xFFFFFFFF, 1096851, 32);
namespace\f94(($l9 + 1440) & 0xFFFFFFFF, 1068410, 24);
F1048::run(($l9 + 1440) & 0xFFFFFFFF, ($l9 + 1256) & 0xFFFFFFFF);
namespace\f94(($l9 + 1440) & 0xFFFFFFFF, 1096904, 23);
namespace\f94(($l9 + 1440) & 0xFFFFFFFF, 1096829, 21);
if ((((namespace\__loadI64($l9 + 1272)) < 1))) { goto B948; }
namespace\f64(($l9 + 1256) & 0xFFFFFFFF);
B948:
if ((((namespace\__loadI64($l9 + 1128)) < 1))) { goto B623; }
namespace\f64(($l9 + 1112) & 0xFFFFFFFF);
B623:
$l4 = ($l0 + 280) & 0xFFFFFFFF;
namespace\f94(($l9 + 1440) & 0xFFFFFFFF, 1097659, 12);
namespace\f94(($l9 + 1440) & 0xFFFFFFFF, 1097457, 13);
namespace\f94(($l9 + 1440) & 0xFFFFFFFF, 1068638, 19);
$l3 = (namespace\__loadI64($l9 + 1456));
$l8 = (namespace\__loadI64($l9 + 1448));
$l7 = (namespace\__loadI32($l9 + 1440));
if ((((namespace\__loadI328U($l9 + 944)) !== 1))) { goto B969; }
F2625::run(($l9 + 944) & 0xFFFFFFFF);
B969:
F1068::run(($l9 + 944) & 0xFFFFFFFF, 1247984);
$l2 = (namespace\__loadI32($l9 + 944));
$l11 = (namespace\__loadI64($l9 + 952));
$l26 = (F409::run($l4, (($l11 === 0)) ? 1299584 : $l2, $l11, (($l8 === 0)) ? 1299584 : $l7, $l8, 0));
if ((((namespace\__loadI64($l9 + 960)) === 0))) { goto B982; }
namespace\f80($l2);
B982:
if ((($l3 === 0))) { goto B453; }
namespace\f80($l7);
B453:
if (((((((namespace\__loadI328U($l0 + 560)) + 4294967295) & 0xFFFFFFFF) & 255) > 5))) { goto B450; }
$l1 = (namespace\__loadI328U($l0 + 866));
F2208::run(($l9 + 1440) & 0xFFFFFFFF, 1219360);
F1798::run(($l9 + 1416) & 0xFFFFFFFF, 1246400);
F919::run(($l9 + 1392) & 0xFFFFFFFF, 62289, 65536, 71372);
F919::run(($l9 + 1368) & 0xFFFFFFFF, 28578, 14581, 912);
F919::run(($l9 + 1344) & 0xFFFFFFFF, 25241, 46981, 6362);
F919::run(($l9 + 1320) & 0xFFFFFFFF, 9376, 3972, 46799);
namespace\f93(($l9 + 944) & 0xFFFFFFFF, 16);
namespace\f94(($l9 + 944) & 0xFFFFFFFF, 1050497, 4);
F722::run(($l9 + 944) & 0xFFFFFFFF, 0);
F722::run(($l9 + 944) & 0xFFFFFFFF, 16777216);
F727::run(($l9 + 944) & 0xFFFFFFFF, 13058);
$l27 = (namespace\__loadI64($l9 + 960));
$l29 = (namespace\__loadI64($l9 + 944));
$l28 = (namespace\__loadI64($l9 + 1448));
$l30 = namespace\__add64((((\is_int($v64 = $l28 + 3) ? $v64 : namespace\__add64($l28, 3))) & 562949953421308), 240);
$l31 = (namespace\__loadI64($l9 + 1424));
$l32 = namespace\__add64($l30, (((\is_int($v64 = $l31 + 3) ? $v64 : namespace\__add64($l31, 3))) & 562949953421308));
$l33 = (namespace\__loadI64($l9 + 1400));
$l34 = namespace\__add64($l32, (((\is_int($v64 = $l33 + 3) ? $v64 : namespace\__add64($l33, 3))) & 562949953421308));
$l35 = (namespace\__loadI64($l9 + 1376));
$l36 = namespace\__add64($l34, (((\is_int($v64 = $l35 + 3) ? $v64 : namespace\__add64($l35, 3))) & 562949953421308));
$l37 = (namespace\__loadI64($l9 + 1352));
$l38 = namespace\__add64($l36, (((\is_int($v64 = $l37 + 3) ? $v64 : namespace\__add64($l37, 3))) & 562949953421308));
$l39 = (namespace\__loadI64($l9 + 1328));
$l11 = namespace\__add64($l38, (((\is_int($v64 = $l39 + 3) ? $v64 : namespace\__add64($l39, 3))) & 562949953421308));
$l3 = (namespace\__loadI64($l9 + 952));
$l8 = namespace\__add64($l11, (((\is_int($v64 = $l3 + 3) ? $v64 : namespace\__add64($l3, 3))) & 562949953421308));
namespace\f93(($l9 + 1296) & 0xFFFFFFFF, $l8);
F717::run(($l9 + 1296) & 0xFFFFFFFF, ($l8 & 0xFFFFFFFF));
F722::run(($l9 + 1296) & 0xFFFFFFFF, 0);
F722::run(($l9 + 1296) & 0xFFFFFFFF, 4098);
namespace\f94(($l9 + 1296) & 0xFFFFFFFF, 1053558, 4);
namespace\f94(($l9 + 1296) & 0xFFFFFFFF, 1094440, 4);
namespace\f94(($l9 + 1296) & 0xFFFFFFFF, 1094037, 4);
F727::run(($l9 + 1296) & 0xFFFFFFFF, 58375);
F727::run(($l9 + 1296) & 0xFFFFFFFF, 256);
F727::run(($l9 + 1296) & 0xFFFFFFFF, 256);
F727::run(($l9 + 1296) & 0xFFFFFFFF, 0);
F727::run(($l9 + 1296) & 0xFFFFFFFF, 0);
F727::run(($l9 + 1296) & 0xFFFFFFFF, 0);
namespace\f94(($l9 + 1296) & 0xFFFFFFFF, 1054457, 4);
F722::run(($l9 + 1296) & 0xFFFFFFFF, 0);
F722::run(($l9 + 1296) & 0xFFFFFFFF, 0);
F722::run(($l9 + 1296) & 0xFFFFFFFF, 0);
F722::run(($l9 + 1296) & 0xFFFFFFFF, 0);
F722::run(($l9 + 1296) & 0xFFFFFFFF, 0);
F722::run(($l9 + 1296) & 0xFFFFFFFF, 0);
F722::run(($l9 + 1296) & 0xFFFFFFFF, 0);
F722::run(($l9 + 1296) & 0xFFFFFFFF, 3606446080);
F722::run(($l9 + 1296) & 0xFFFFFFFF, 256);
F722::run(($l9 + 1296) & 0xFFFFFFFF, 768802816);
F722::run(($l9 + 1296) & 0xFFFFFFFF, 0);
$l8 = 44;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l8 === 0))) { goto B1059; }
namespace\f95(($l9 + 1296) & 0xFFFFFFFF, 0);
$l8 = (\is_int($v64 = $l8 + -1) ? $v64 : namespace\__add64($l8, -1));
continue 1;
}
B1059:
F722::run(($l9 + 1296) & 0xFFFFFFFF, 150994944);
namespace\__storeI32($l9 + 1288, 1649693251);
namespace\__storeI64($l9 + 1280, 7445666533584687683);
namespace\__storeI64($l9 + 1272, 7086512258483247450);
namespace\__storeI64($l9 + 1264, 8239433763360370804);
namespace\__storeI64($l9 + 1256, 7165352851372602211);
namespace\__storeI64($l9 + 1248, $l11);
namespace\__storeI64($l9 + 1240, $l11);
namespace\__storeI64($l9 + 1232, $l11);
namespace\__storeI64($l9 + 1224, $l38);
namespace\__storeI64($l9 + 1216, $l36);
namespace\__storeI64($l9 + 1208, $l34);
namespace\__storeI64($l9 + 1200, $l32);
namespace\__storeI64($l9 + 1192, $l30);
namespace\__storeI64($l9 + 1184, 240);
namespace\__storeI64($l9 + 1176, $l3);
namespace\__storeI64($l9 + 1168, $l3);
namespace\__storeI64($l9 + 1160, $l3);
namespace\__storeI64($l9 + 1152, $l39);
namespace\__storeI64($l9 + 1144, $l37);
namespace\__storeI64($l9 + 1136, $l35);
namespace\__storeI64($l9 + 1128, $l33);
namespace\__storeI64($l9 + 1120, $l31);
namespace\__storeI64($l9 + 1112, $l28);
$l7 = ($l9 + 1112) & 0xFFFFFFFF;
$l4 = ($l9 + 1184) & 0xFFFFFFFF;
$l2 = ($l9 + 1256) & 0xFFFFFFFF;
$l8 = 9;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l8 === 0))) { goto B1097; }
$t311 = namespace\__loadI32($l2);
F717::run(($l9 + 1296) & 0xFFFFFFFF, $t311);
$t312 = namespace\__loadI32($l4);
F717::run(($l9 + 1296) & 0xFFFFFFFF, $t312);
$t313 = namespace\__loadI32($l7);
F717::run(($l9 + 1296) & 0xFFFFFFFF, $t313);
$l8 = (\is_int($v64 = $l8 + -1) ? $v64 : namespace\__add64($l8, -1));
$l2 = ($l2 + 4) & 0xFFFFFFFF;
$l4 = ($l4 + 8) & 0xFFFFFFFF;
$l7 = ($l7 + 8) & 0xFFFFFFFF;
continue 1;
}
B1097:
namespace\__storeI64($l9 + 960, (namespace\__loadI64($l9 + 1456)));
namespace\__storeI64($l9 + 952, (namespace\__loadI64($l9 + 1448)));
namespace\__storeI64($l9 + 944, (namespace\__loadI64($l9 + 1440)));
namespace\__storeI64($l9 + 968, (namespace\__loadI64($l9 + 1416)));
namespace\__storeI64($l9 + 976, (namespace\__loadI64($l9 + 1424)));
namespace\__storeI64($l9 + 984, (namespace\__loadI64($l9 + 1432)));
namespace\__storeI64($l9 + 992, (namespace\__loadI64($l9 + 1392)));
namespace\__storeI64($l9 + 1000, (namespace\__loadI64($l9 + 1400)));
namespace\__storeI64($l9 + 1008, (namespace\__loadI64($l9 + 1408)));
namespace\__storeI64($l9 + 1032, (namespace\__loadI64($l9 + 1384)));
namespace\__storeI64($l9 + 1024, (namespace\__loadI64($l9 + 1376)));
namespace\__storeI64($l9 + 1016, (namespace\__loadI64($l9 + 1368)));
namespace\__storeI64($l9 + 1056, (namespace\__loadI64($l9 + 1360)));
namespace\__storeI64($l9 + 1048, (namespace\__loadI64($l9 + 1352)));
namespace\__storeI64($l9 + 1040, (namespace\__loadI64($l9 + 1344)));
namespace\__storeI64($l9 + 1080, (namespace\__loadI64($l9 + 1336)));
namespace\__storeI64($l9 + 1072, (namespace\__loadI64($l9 + 1328)));
namespace\__storeI64($l9 + 1064, (namespace\__loadI64($l9 + 1320)));
namespace\__storeI64($l9 + 1104, $l27);
namespace\__storeI64($l9 + 1096, $l3);
namespace\__storeI64($l9 + 1088, $l29);
$l8 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l8 === 7))) { goto B1158; }
$l7 = ((($l9 + 944) & 0xFFFFFFFF) + (namespace\__mul32((($l8 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF;
$t333 = namespace\__loadI32($l7);
$l3 = (namespace\__loadI64((($l7 + 8) & 0xFFFFFFFF)));
namespace\f205(($l9 + 1296) & 0xFFFFFFFF, (($l3 === 0)) ? 1299584 : $t333, $l3);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if (((((namespace\__loadI328U($l9 + 1304)) & 3) === 0))) { goto B1157; }
namespace\f95(($l9 + 1296) & 0xFFFFFFFF, 0);
continue 1;
}
B1158:
F2626::run(($l9 + 944) & 0xFFFFFFFF);
$l3 = (namespace\__loadI64($l9 + 1312));
$l7 = (namespace\__loadI32($l9 + 1296));
$l8 = (namespace\__loadI64($l9 + 1304));
F1068::run(($l9 + 944) & 0xFFFFFFFF, 1245608);
$l4 = (namespace\__loadI32($l9 + 944));
$l11 = (namespace\__loadI64($l9 + 952));
$l25 = (F409::run(($l0 + 280) & 0xFFFFFFFF, (($l11 === 0)) ? 1299584 : $l4, $l11, (($l8 === 0)) ? 1299584 : $l7, $l8, $l1));
if ((((namespace\__loadI64($l9 + 960)) === 0))) { goto B1189; }
namespace\f80($l4);
B1189:
if ((($l3 === 0))) { goto B450; }
namespace\f80($l7);
goto B450;
B1157:
$l8 = (\is_int($v64 = $l8 + 1) ? $v64 : namespace\__add64($l8, 1));
continue 1;
}
B452:
namespace\f48(787336019, 30);
namespace\__trap();
B451:
namespace\f45(787336019, 21);
namespace\__trap();
B450:
if (($l24)) { goto B1211; }
$l3 = (namespace\__loadI64($l0 + 496));
$l7 = (int)(($l3 === 0));
if (($l7)) { goto B1211; }
$t349 = namespace\__loadI32($l0 + 488);
$l17 = ($l7) ? 1299584 : $t349;
$l18 = ($l0 + 280) & 0xFFFFFFFF;
$l19 = (namespace\__loadI328U($l0 + 866));
$l8 = 0;
namespace\f73(($l9 + 104) & 0xFFFFFFFF, 0, 0, 0, 8, $l3, 0, 1940359667);
namespace\__storeI64($l9 + 952, 0);
namespace\__storeI32($l9 + 948, 0);
namespace\__storeI64($l9 + 960, (namespace\__loadI64($l9 + 120)));
namespace\__storeI6432($l9 + 944, (namespace\__loadI64($l9 + 104)));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l3 === $l8))) { goto B1232; }
namespace\__storeI64((namespace\f69(($l9 + 944) & 0xFFFFFFFF, 8, 1940359667)), $l8);
$l8 = (\is_int($v64 = $l8 + 1) ? $v64 : namespace\__add64($l8, 1));
continue 1;
}
B1232:
$l31 = (namespace\__loadI64($l9 + 952));
$l33 = (((1 ^ \PHP_INT_MIN) < ($l31 ^ \PHP_INT_MIN))) ? $l31 : 1;
$l16 = (namespace\__loadI32($l9 + 944));
$l30 = 1;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l30 === $l33))) { goto B1252; }
$l32 = (namespace\__loadI64((($l16 + (((($l30 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)));
$l15 = ($l17 + (namespace\__mul32((($l32 & 0xFFFFFFFF)), 104))) & 0xFFFFFFFF;
$l3 = $l30;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if (((((int)(($l3 === 0))) === 0))) { goto B1261; }
$l3 = 0;
goto B1251;
B1261:
$l8 = (namespace\__loadI64($l15 + 16));
$t361 = namespace\__loadI64($l15 + 8);
$l4 = (int)(($l8 < -6917529027641081856));
$l11 = ($l4) ? (((($l8 >> 56) & 255)) & 31) : $t361;
$l29 = (\is_int($v64 = $l3 + -1) ? $v64 : namespace\__add64($l3, -1));
$l28 = (namespace\__loadI64((($l16 + (((($l29 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)));
$l7 = ($l17 + (namespace\__mul32((($l28 & 0xFFFFFFFF)), 104))) & 0xFFFFFFFF;
$l8 = (namespace\__loadI64($l7 + 16));
$t364 = namespace\__loadI64($l7 + 8);
$l2 = (int)(($l8 < -6917529027641081856));
$l27 = ($l2) ? (((($l8 >> 56) & 255)) & 31) : $t364;
$l8 = ((($l11 ^ \PHP_INT_MIN) < ($l27 ^ \PHP_INT_MIN))) ? $l11 : $l27;
$t365 = namespace\__loadI32($l7);
$l7 = ($l2) ? $l7 : $t365;
$t366 = namespace\__loadI32($l15);
$l4 = ($l4) ? $l15 : $t366;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l8 === 0))) { goto B1287; }
$l8 = (\is_int($v64 = $l8 + -1) ? $v64 : namespace\__add64($l8, -1));
$l2 = (namespace\__loadI328U($l7));
$l1 = (namespace\__loadI328U($l4));
$l4 = ($l4 + 1) & 0xFFFFFFFF;
$l7 = ($l7 + 1) & 0xFFFFFFFF;
if ((($l1 === $l2))) { continue 1; }
break;
}
if ((($l1 >= $l2))) { goto B1251; }
goto B1286;
B1287:
if ((!(($l11 ^ \PHP_INT_MIN) < ($l27 ^ \PHP_INT_MIN)))) { goto B1251; }
B1286:
namespace\__storeI64((($l16 + (((($l3 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), $l28);
$l3 = $l29;
continue 1;
}
B1252:
$l40 = 0;
$l41 = (int)(($l31 === 0));
if (($l41)) { goto B1316; }
namespace\f73(($l9 + 80) & 0xFFFFFFFF, 0, 0, 0, 4, $l31, 0, 1940359667);
$l40 = (namespace\__loadI32($l9 + 80));
B1316:
namespace\f93(($l9 + 800) & 0xFFFFFFFF, namespace\__add64(((\is_int($v64 = $l31 * 48) ? $v64 : namespace\__mul64($l31, 48))), 64));
namespace\f94(($l9 + 800) & 0xFFFFFFFF, 1061559, 29);
$l3 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l3 === $l31))) { goto B1331; }
$l1 = ($l3 & 0xFFFFFFFF);
$t376 = namespace\__loadI32((($l16 + (($l1 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l2 = ($l17 + ((($t376 * 104) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l8 = (namespace\__loadI64((($l2 + 16) & 0xFFFFFFFF)));
$t378 = namespace\__loadI64((($l2 + 8) & 0xFFFFFFFF));
$l7 = (int)(($l8 < -6917529027641081856));
$l11 = ($l7) ? (((($l8 >> 56) & 255)) & 31) : $t378;
if (((((int)(($l11 === 0))) === 0))) { goto B1330; }
namespace\__store24($l9 + 1416, 0, 14, 1055095);
goto B1329;
B1331:
if ((((namespace\__loadI64($l9 + 960)) === 0))) { goto B1350; }
namespace\f80($l16);
B1350:
namespace\f94(($l9 + 800) & 0xFFFFFFFF, 1068832, 8);
$l32 = ((F938::run($l18, ($l9 + 800) & 0xFFFFFFFF)) << (32 & 63)) | 1;
goto B1210;
B1330:
namespace\__storeI64($l9 + 1424, $l11);
namespace\__storeI32($l9 + 1420, 0);
namespace\__storeI64($l9 + 1432, (($l8 === 0)) ? 0 : -5764607523034234880);
$t383 = namespace\__loadI32($l2);
namespace\__storeI32($l9 + 1416, ($l7) ? $l2 : $t383);
if ((($l8 === 0))) { goto B1329; }
namespace\f115(($l9 + 1416) & 0xFFFFFFFF);
B1329:
$l3 = (\is_int($v64 = $l3 + 1) ? $v64 : namespace\__add64($l3, 1));
$l8 = (namespace\__loadI64($l9 + 1432));
namespace\__storeI64($l9 + 1200, $l8);
namespace\__storeI64($l9 + 1184, (namespace\__loadI64($l9 + 1416)));
$l11 = (namespace\__loadI64($l9 + 1424));
namespace\__storeI64($l9 + 1192, $l11);
$l7 = (int)(($l8 < -6917529027641081856));
$l8 = ($l7) ? (((($l8 >> 56) & 255)) & 31) : $l11;
namespace\f93(($l9 + 1464) & 0xFFFFFFFF, $l8);
$t388 = namespace\__loadI32($l9 + 1184);
$l7 = ($l7) ? (($l9 + 1184) & 0xFFFFFFFF) : $t388;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l8 === 0))) { goto B1384; }
$l4 = (namespace\__loadI328U($l7));
namespace\f95(($l9 + 1464) & 0xFFFFFFFF, ((((($l4 + 4294967264) & 0xFFFFFFFF) & 255) < 95)) ? $l4 : 95);
$l8 = (\is_int($v64 = $l8 + -1) ? $v64 : namespace\__add64($l8, -1));
$l7 = ($l7 + 1) & 0xFFFFFFFF;
continue 1;
}
B1384:
if ((((namespace\__loadI64($l9 + 1472)) !== 0))) { goto B1398; }
$l11 = 0;
$l8 = 14;
$l7 = 1055095;
if ((((namespace\__loadI64($l9 + 1480)) === 0))) { goto B1397; }
namespace\f80((namespace\__loadI6432U($l9 + 1464)));
goto B1397;
B1398:
F734::run(($l9 + 56) & 0xFFFFFFFF, ($l9 + 1464) & 0xFFFFFFFF);
$l11 = (namespace\__loadI64($l9 + 72));
$l8 = (namespace\__loadI64($l9 + 64));
$l7 = (namespace\__loadI32($l9 + 56));
B1397:
namespace\__storeI32($l9 + 1116, 0);
namespace\__storeI32($l9 + 1112, $l7);
namespace\__storeI64($l9 + 1120, $l8);
namespace\__storeI64($l9 + 1128, $l11);
$l8 = (namespace\__loadI64((($l2 + 40) & 0xFFFFFFFF)));
$t400 = namespace\__loadI64((($l2 + 32) & 0xFFFFFFFF));
$l7 = (int)(($l8 < -6917529027641081856));
$l27 = ($l7) ? (((($l8 >> 56) & 255)) & 31) : $t400;
if (((((int)(($l27 === 0))) === 0))) { goto B1425; }
$l27 = 0;
namespace\__store24($l9 + 1392, 0, 24, 1055665);
goto B1424;
B1425:
namespace\__storeI64($l9 + 1400, $l27);
namespace\__storeI32($l9 + 1396, 0);
$l27 = (($l8 === 0)) ? 0 : -5764607523034234880;
namespace\__storeI64($l9 + 1408, $l27);
$t402 = namespace\__loadI32($l2 + 24);
namespace\__storeI32($l9 + 1392, ($l7) ? (($l2 + 24) & 0xFFFFFFFF) : $t402);
if ((($l8 === 0))) { goto B1424; }
namespace\f115(($l9 + 1392) & 0xFFFFFFFF);
$l27 = (namespace\__loadI64($l9 + 1408));
B1424:
$l8 = (namespace\__loadI64((($l2 + 64) & 0xFFFFFFFF)));
$t406 = namespace\__loadI64((($l2 + 56) & 0xFFFFFFFF));
$l7 = (int)(($l8 < -6917529027641081856));
$l29 = ($l7) ? (((($l8 >> 56) & 255)) & 31) : $t406;
if ((($l29 !== 0))) { goto B1454; }
namespace\__storeI32($l9 + 1372, 0);
$l8 = (namespace\__loadI64($l9 + 1200));
$l7 = (int)(($l8 === 0));
namespace\__storeI64($l9 + 1384, ($l7) ? 0 : -5764607523034234880);
$t409 = namespace\__loadI32($l9 + 1184);
$l4 = (int)(($l8 < -6917529027641081856));
namespace\__storeI32($l9 + 1368, ($l4) ? (($l9 + 1184) & 0xFFFFFFFF) : $t409);
$t410 = namespace\__loadI64($l9 + 1192);
namespace\__storeI64($l9 + 1376, ($l4) ? (((($l8 >> 56) & 255)) & 31) : $t410);
if ((($l7 === 0))) { goto B1453; }
goto B1452;
B1454:
namespace\__storeI64($l9 + 1376, $l29);
namespace\__storeI32($l9 + 1372, 0);
$l4 = (int)(($l8 === 0));
namespace\__storeI64($l9 + 1384, ($l4) ? 0 : -5764607523034234880);
$t412 = namespace\__loadI32($l2 + 48);
namespace\__storeI32($l9 + 1368, ($l7) ? (($l2 + 48) & 0xFFFFFFFF) : $t412);
if (($l4)) { goto B1452; }
B1453:
namespace\f115(($l9 + 1368) & 0xFFFFFFFF);
B1452:
namespace\__storeI64($l9 + 1272, (namespace\__loadI64($l9 + 1384)));
namespace\__storeI64($l9 + 1264, (namespace\__loadI64($l9 + 1376)));
namespace\__storeI64($l9 + 1256, (namespace\__loadI64($l9 + 1368)));
$t417 = namespace\__loadI32($l2 + 72);
$l8 = (namespace\__loadI64($l2 + 80));
$l7 = (($l8 === 0)) ? 1299584 : $t417;
F1754::run(($l9 + 40) & 0xFFFFFFFF, $l7, $l8);
namespace\__storeI64($l9 + 1352, (namespace\__loadI64($l9 + 48)));
namespace\__storeI64($l9 + 1344, (namespace\__loadI64($l9 + 40)));
namespace\f93(($l9 + 1440) & 0xFFFFFFFF, 192);
namespace\f94(($l9 + 1440) & 0xFFFFFFFF, 1093487, 29);
F1799::run(($l9 + 1440) & 0xFFFFFFFF, ($l9 + 1392) & 0xFFFFFFFF);
if ((($l27 < 1))) { goto B1505; }
namespace\f64(($l9 + 1392) & 0xFFFFFFFF);
B1505:
namespace\f94(($l9 + 1440) & 0xFFFFFFFF, 1093414, 18);
F738::run(($l9 + 1440) & 0xFFFFFFFF, $l8);
namespace\f94(($l9 + 1440) & 0xFFFFFFFF, 1093460, 15);
F1782::run(($l9 + 1440) & 0xFFFFFFFF, ($l9 + 440) & 0xFFFFFFFF);
namespace\f94(($l9 + 1440) & 0xFFFFFFFF, 1093476, 10);
F1782::run(($l9 + 1440) & 0xFFFFFFFF, ($l9 + 440) & 0xFFFFFFFF);
namespace\f94(($l9 + 1440) & 0xFFFFFFFF, 1069286, 12);
F2527::run(($l9 + 1440) & 0xFFFFFFFF, ($l9 + 1344) & 0xFFFFFFFF);
namespace\f94(($l9 + 1440) & 0xFFFFFFFF, 1068847, 4);
$l4 = (namespace\__loadI32($l9 + 1440));
$l27 = (namespace\__loadI64($l9 + 1448));
$l7 = (F409::run($l18, (($l27 === 0)) ? 1299584 : $l4, $l27, $l7, $l8, $l19));
if ((((namespace\__loadI64($l9 + 1456)) === 0))) { goto B1525; }
namespace\f80($l4);
B1525:
namespace\f93(($l9 + 776) & 0xFFFFFFFF, 256);
namespace\f94(($l9 + 776) & 0xFFFFFFFF, 1094350, 22);
F1782::run(($l9 + 776) & 0xFFFFFFFF, ($l9 + 1112) & 0xFFFFFFFF);
if ((($l11 < 1))) { goto B1534; }
namespace\f64(($l9 + 1112) & 0xFFFFFFFF);
B1534:
namespace\f94(($l9 + 776) & 0xFFFFFFFF, 1094344, 5);
F1781::run(($l9 + 776) & 0xFFFFFFFF, ($l9 + 1184) & 0xFFFFFFFF);
namespace\f94(($l9 + 776) & 0xFFFFFFFF, 1093989, 7);
F1780::run(($l9 + 776) & 0xFFFFFFFF, ($l9 + 1256) & 0xFFFFFFFF);
if ((((namespace\__loadI64($l9 + 1272)) < 1))) { goto B1543; }
namespace\f64(($l9 + 1256) & 0xFFFFFFFF);
B1543:
namespace\f94(($l9 + 776) & 0xFFFFFFFF, 1089405, 18);
$l4 = (namespace\__loadI328U($l2 + 96));
$t431 = namespace\__loadI32((($l4 << (2 & 31)) & 0xFFFFFFFF) + 1226664);
$t432 = namespace\__loadI64((($l4 << (3 & 31)) & 0xFFFFFFFF) + 1226624);
namespace\f94(($l9 + 776) & 0xFFFFFFFF, $t431, $t432);
namespace\f94(($l9 + 776) & 0xFFFFFFFF, 1094373, 11);
$l8 = $l7;
F738::run(($l9 + 776) & 0xFFFFFFFF, $l8);
namespace\f94(($l9 + 776) & 0xFFFFFFFF, 1094340, 9);
F738::run(($l9 + 776) & 0xFFFFFFFF, $l8);
namespace\f94(($l9 + 776) & 0xFFFFFFFF, 1068841, 10);
$l7 = (F938::run($l18, ($l9 + 776) & 0xFFFFFFFF));
namespace\__storeI32((($l40 + (($l1 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), $l7);
namespace\f95(($l9 + 800) & 0xFFFFFFFF, 32);
F1780::run(($l9 + 800) & 0xFFFFFFFF, ($l9 + 1184) & 0xFFFFFFFF);
if ((((namespace\__loadI64($l9 + 1200)) < 1))) { goto B1566; }
namespace\f64(($l9 + 1184) & 0xFFFFFFFF);
B1566:
namespace\f95(($l9 + 800) & 0xFFFFFFFF, 32);
F738::run(($l9 + 800) & 0xFFFFFFFF, $l7);
namespace\f94(($l9 + 800) & 0xFFFFFFFF, 1061929, 4);
continue 1;
}
B1251:
namespace\__storeI64((($l16 + (((($l3 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), $l32);
$l30 = (\is_int($v64 = $l30 + 1) ? $v64 : namespace\__add64($l30, 1));
continue 1;
}
B1211:
$l41 = 1;
$l31 = 0;
$l40 = 0;
$l32 = 0;
B1210:
if (($l10 & 255)) { goto B1588; }
$l14 = 0;
$l12 = 1098293;
if ((($l13 < 1))) { goto B1593; }
namespace\f64(($l9 + 440) & 0xFFFFFFFF);
B1593:
$l13 = 0;
B1588:
namespace\__store24($l9 + 416, $l13, $l14, $l12);
$l7 = (namespace\__loadI32($l0 + 848));
namespace\__storeI64($l9 + 944, 0);
namespace\__storeI64($l9 + 952, 0);
namespace\__storeI64($l9 + 960, 0);
namespace\f94(($l9 + 944) & 0xFFFFFFFF, 1069283, 2);
F2436::run(($l9 + 944) & 0xFFFFFFFF, 1245584, ($l9 + 488) & 0xFFFFFFFF);
$l42 = ($l9 + 512) & 0xFFFFFFFF;
F2436::run(($l9 + 944) & 0xFFFFFFFF, 1247048, $l42);
$l43 = ($l9 + 536) & 0xFFFFFFFF;
F2436::run(($l9 + 944) & 0xFFFFFFFF, 1245416, $l43);
F2436::run(($l9 + 944) & 0xFFFFFFFF, 1245560, ($l9 + 560) & 0xFFFFFFFF);
$l8 = (namespace\__loadI64($l9 + 600));
$t440 = namespace\__loadI64($l9 + 592);
$l4 = (int)(($l8 < -6917529027641081856));
$l3 = ($l4) ? (((($l8 >> 56) & 255)) & 31) : $t440;
if ((($l3 === 0))) { goto B1617; }
namespace\__storeI64($l9 + 1264, $l3);
namespace\__storeI32($l9 + 1260, 0);
$l2 = (int)(($l8 === 0));
namespace\__storeI64($l9 + 1272, ($l2) ? 0 : -5764607523034234880);
$t442 = namespace\__loadI32($l9 + 584);
namespace\__storeI32($l9 + 1256, ($l4) ? (($l9 + 584) & 0xFFFFFFFF) : $t442);
if (($l2)) { goto B1616; }
namespace\f115(($l9 + 1256) & 0xFFFFFFFF);
goto B1616;
B1617:
namespace\__store24($l9 + 1256, 0, 14, 1089070);
B1616:
namespace\__storeI64($l9 + 1200, (namespace\__loadI64($l9 + 1272)));
namespace\__storeI64($l9 + 1192, (namespace\__loadI64($l9 + 1264)));
namespace\__storeI64($l9 + 1184, (namespace\__loadI64($l9 + 1256)));
$l8 = (namespace\__loadI64($l9 + 624));
$t448 = namespace\__loadI64($l9 + 616);
$l4 = (int)(($l8 < -6917529027641081856));
$l3 = ($l4) ? (((($l8 >> 56) & 255)) & 31) : $t448;
if ((($l3 === 0))) { goto B1648; }
namespace\__storeI64($l9 + 1448, $l3);
namespace\__storeI32($l9 + 1444, 0);
$l2 = (int)(($l8 === 0));
namespace\__storeI64($l9 + 1456, ($l2) ? 0 : -5764607523034234880);
$t450 = namespace\__loadI32($l9 + 608);
namespace\__storeI32($l9 + 1440, ($l4) ? (($l9 + 608) & 0xFFFFFFFF) : $t450);
if (($l2)) { goto B1647; }
namespace\f115(($l9 + 1440) & 0xFFFFFFFF);
goto B1647;
B1648:
namespace\__store24($l9 + 1440, 0, 27, 1090114);
B1647:
namespace\__storeI64($l9 + 1128, (namespace\__loadI64($l9 + 1456)));
namespace\__storeI64($l9 + 1120, (namespace\__loadI64($l9 + 1448)));
namespace\__storeI64($l9 + 1112, (namespace\__loadI64($l9 + 1440)));
namespace\f94(($l9 + 944) & 0xFFFFFFFF, 1092946, 10);
F1780::run(($l9 + 944) & 0xFFFFFFFF, ($l9 + 1184) & 0xFFFFFFFF);
if ((((namespace\__loadI64($l9 + 1200)) < 1))) { goto B1680; }
namespace\f64(($l9 + 1184) & 0xFFFFFFFF);
B1680:
namespace\f94(($l9 + 944) & 0xFFFFFFFF, 1093043, 11);
F1780::run(($l9 + 944) & 0xFFFFFFFF, ($l9 + 1112) & 0xFFFFFFFF);
if ((((namespace\__loadI64($l9 + 1128)) < 1))) { goto B1688; }
namespace\f64(($l9 + 1112) & 0xFFFFFFFF);
B1688:
if (((((($l13 < -6917529027641081856)) ? (((($l13 >> 56) & 255)) & 31) : $l14) === 0))) { goto B1694; }
namespace\f94(($l9 + 944) & 0xFFFFFFFF, 1093460, 15);
F1782::run(($l9 + 944) & 0xFFFFFFFF, ($l9 + 416) & 0xFFFFFFFF);
namespace\f94(($l9 + 944) & 0xFFFFFFFF, 1093476, 10);
F1782::run(($l9 + 944) & 0xFFFFFFFF, ($l9 + 416) & 0xFFFFFFFF);
B1694:
namespace\f94(($l9 + 944) & 0xFFFFFFFF, 1068933, 3);
namespace\__storeI64($l9 + 320, (namespace\__loadI64($l9 + 960)));
namespace\__storeI64($l9 + 312, (namespace\__loadI64($l9 + 952)));
namespace\__storeI64($l9 + 304, (namespace\__loadI64($l9 + 944)));
if ((($l13 < 1))) { goto B1709; }
namespace\f64(($l9 + 416) & 0xFFFFFFFF);
B1709:
$l17 = ($l0 + 280) & 0xFFFFFFFF;
F415::run($l17, $l7, ($l9 + 304) & 0xFFFFFFFF);
$l7 = (namespace\__loadI32($l0 + 844));
$l4 = (namespace\__loadI32($l0 + 736));
$l8 = (namespace\__loadI64($l0 + 744));
namespace\f93(($l9 + 944) & 0xFFFFFFFF, namespace\__add64(((\is_int($v64 = $l8 * 10) ? $v64 : namespace\__mul64($l8, 10))), 64));
F413::run(($l9 + 944) & 0xFFFFFFFF, 1247816, (($l8 === 0)) ? 1299584 : $l4, $l8);
F414::run(($l9 + 944) & 0xFFFFFFFF, 1247768, $l8);
namespace\f94(($l9 + 944) & 0xFFFFFFFF, 1068933, 3);
namespace\__storeI64($l9 + 296, (namespace\__loadI64($l9 + 960)));
namespace\__storeI64($l9 + 288, (namespace\__loadI64($l9 + 952)));
namespace\__storeI64($l9 + 280, (namespace\__loadI64($l9 + 944)));
F415::run($l17, $l7, ($l9 + 280) & 0xFFFFFFFF);
$l30 = 0;
if ((($l6 === 0))) { goto B1734; }
$l27 = (namespace\__loadI64($l0 + 744));
if ((($l27 === 0))) { goto B1734; }
$l20 = (namespace\__loadI32($l0 + 760));
$l29 = (namespace\__loadI64($l0 + 768));
$l21 = (namespace\__loadI32($l0 + 736));
$l1 = ($l9 + 968) & 0xFFFFFFFF;
$l19 = (F96::run($l17));
namespace\__zero24($l9 + 1184);
namespace\__storeI64($l9 + 1112, 0);
namespace\__storeI64($l9 + 1120, 0);
namespace\__storeI64($l9 + 1128, 0);
namespace\__storeI64($l9 + 1256, 0);
namespace\__storeI64($l9 + 1264, 0);
namespace\__storeI64($l9 + 1272, 0);
namespace\__storeI64($l9 + 1440, 0);
namespace\__storeI64($l9 + 1448, 0);
namespace\__storeI64($l9 + 1456, 0);
$l11 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l11 !== $l6))) { goto B1777; }
if ((((namespace\__loadI64($l9 + 1456)) === 0))) { goto B1780; }
namespace\f80((namespace\__loadI6432U($l9 + 1440)));
B1780:
if ((((namespace\__loadI64($l9 + 1272)) === 0))) { goto B1787; }
namespace\f80((namespace\__loadI6432U($l9 + 1256)));
B1787:
$l4 = (namespace\__loadI32($l9 + 1184));
$l8 = (namespace\__loadI64($l9 + 1192));
$l2 = 0;
$l3 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l8 === $l3))) { goto B1776; }
$l1 = $l19;
$l7 = ($l4 + $l2) & 0xFFFFFFFF;
$l15 = (namespace\__loadI32((($l7 + 64) & 0xFFFFFFFF)));
if (((($l15 >= 0x80000000 ? $l15 - 0x100000000 : $l15) < namespace\__s32(0)))) { goto B1805; }
if ((!(($l15 ^ \PHP_INT_MIN) < ($l8 ^ \PHP_INT_MIN)))) { goto B1774; }
$l1 = (namespace\__loadI32((($l4 + ((($l15 * 80) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 56));
B1805:
namespace\__zero24($l9 + 848);
namespace\f94(($l9 + 848) & 0xFFFFFFFF, 1093570, 10);
F1780::run(($l9 + 848) & 0xFFFFFFFF, $l7);
F410::run(($l9 + 848) & 0xFFFFFFFF, 1246808, $l1);
$l1 = (namespace\__loadI32((($l7 + 68) & 0xFFFFFFFF)));
if ((($l1 === 0))) { goto B1822; }
F410::run(($l9 + 848) & 0xFFFFFFFF, 1245848, $l1);
B1822:
$l1 = (namespace\__loadI32((($l7 + 72) & 0xFFFFFFFF)));
if ((($l1 === 0))) { goto B1829; }
F410::run(($l9 + 848) & 0xFFFFFFFF, 1247672, $l1);
B1829:
$l11 = (namespace\__loadI64((($l7 + 32) & 0xFFFFFFFF)));
if ((($l11 === 0))) { goto B1836; }
$l1 = (namespace\__loadI32((($l7 + 24) & 0xFFFFFFFF)));
$l15 = (namespace\__loadI32($l1));
if ((!(($l15 ^ \PHP_INT_MIN) < ($l8 ^ \PHP_INT_MIN)))) { goto B1773; }
$l1 = (namespace\__loadI32((((($l1 + (((($l11 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF) + 4294967292) & 0xFFFFFFFF)));
if ((!(($l1 ^ \PHP_INT_MIN) < ($l8 ^ \PHP_INT_MIN)))) { goto B1772; }
$l1 = (namespace\__loadI32((($l4 + ((($l1 * 80) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 56));
$l15 = (namespace\__loadI32((($l4 + ((($l15 * 80) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 56));
$l11 = (F2060::run($l4, $l8, $l3));
F410::run(($l9 + 848) & 0xFFFFFFFF, 1246664, $l15);
F410::run(($l9 + 848) & 0xFFFFFFFF, 1246112, $l1);
namespace\f94(($l9 + 848) & 0xFFFFFFFF, 1092324, 8);
if ((((namespace\__loadI328U((($l7 + 76) & 0xFFFFFFFF))) !== 1))) { goto B1860; }
namespace\f94(($l9 + 848) & 0xFFFFFFFF, 1089550, 1);
B1860:
F738::run(($l9 + 848) & 0xFFFFFFFF, $l11);
B1836:
$t507 = namespace\__loadI32((($l7 + 60) & 0xFFFFFFFF));
F410::run(($l9 + 848) & 0xFFFFFFFF, 1246496, $t507);
namespace\f94(($l9 + 848) & 0xFFFFFFFF, 1093153, 11);
$t508 = namespace\__loadF64((($l7 + 48) & 0xFFFFFFFF));
F741::run(($l9 + 848) & 0xFFFFFFFF, $t508);
namespace\f94(($l9 + 848) & 0xFFFFFFFF, 1068733, 9);
$t509 = namespace\__loadI32((($l7 + 56) & 0xFFFFFFFF));
F415::run($l17, $t509, ($l9 + 848) & 0xFFFFFFFF);
$l3 = (\is_int($v64 = $l3 + 1) ? $v64 : namespace\__add64($l3, 1));
$l2 = ($l2 + 80) & 0xFFFFFFFF;
continue 1;
}
B1777:
$l2 = ($l5 + (namespace\__mul32((($l11 & 0xFFFFFFFF)), 40))) & 0xFFFFFFFF;
$l8 = (namespace\__loadI6432U($l2 + 32));
$l8 = ((($l8 ^ \PHP_INT_MIN) < ($l27 ^ \PHP_INT_MIN))) ? $l8 : 0;
if ((!(($l8 ^ \PHP_INT_MIN) < ($l29 ^ \PHP_INT_MIN)))) { goto B1775; }
$l15 = ($l8 & 0xFFFFFFFF);
$l12 = (namespace\__loadI32((($l21 + (($l15 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)));
$l11 = (\is_int($v64 = $l11 + 1) ? $v64 : namespace\__add64($l11, 1));
$l7 = (namespace\__loadI328U($l2 + 37));
$l4 = (($l7 > 1)) ? $l7 : 1;
$t514 = namespace\__loadI32($l9 + 1440);
$l3 = (namespace\__loadI64($l9 + 1448));
$l7 = ((($t514 + (($l3 & 0xFFFFFFFF))) & 0xFFFFFFFF) + 4294967295) & 0xFFFFFFFF;
$t516 = namespace\__loadF64((($l20 + (($l15 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$t517 = namespace\__loadF64($l2 + 24);
$l44 = $t516 - $t517;
$l8 = (namespace\__loadI64($l9 + 1264));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if (((((int)(($l3 === 0))) === 0))) { goto B1905; }
$l3 = 0;
goto B1765;
B1905:
if ((((namespace\__loadI328U($l7)) < $l4))) { goto B1765; }
$l7 = ($l7 + 4294967295) & 0xFFFFFFFF;
$l3 = (\is_int($v64 = $l3 + -1) ? $v64 : namespace\__add64($l3, -1));
$l8 = namespace\__sub64($l8, (((int)(($l8 !== 0)))));
continue 1;
}
B1776:
$l11 = 0;
$l29 = (namespace\__loadI64($l9 + 1120));
$l3 = $l29;
$l1 = (namespace\__loadI32($l9 + 1112));
$l7 = $l1;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l3 === 0))) { goto B1927; }
$l2 = (namespace\__loadI32($l7));
$l27 = $l2;
if ((!(($l27 ^ \PHP_INT_MIN) < ($l8 ^ \PHP_INT_MIN)))) { goto B1771; }
if ((((namespace\__loadI328U((($l4 + ((($l2 * 80) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 76)) === 0))) { goto B1938; }
$l2 = 0;
$l27 = 1;
goto B1937;
B1938:
$t529 = F2060::run($l4, $l8, $l27);
$l27 = (\is_int($v64 = $t529 + 1) ? $v64 : namespace\__add64($t529, 1));
$l2 = (int)(($l27 === 0));
B1937:
if (($l2 & 1)) { goto B1770; }
$l27 = (\is_int($v64 = $l11 + $l27) ? $v64 : namespace\__add64($l11, $l27));
if (((($l27 ^ \PHP_INT_MIN) < ($l11 ^ \PHP_INT_MIN)))) { goto B1769; }
$l3 = (\is_int($v64 = $l3 + -1) ? $v64 : namespace\__add64($l3, -1));
$l7 = ($l7 + 4) & 0xFFFFFFFF;
$l11 = $l27;
continue 1;
}
B1927:
namespace\__zero24($l9 + 824);
if ((($l29 === 0))) { goto B1768; }
$l7 = (namespace\__loadI32($l1));
if ((!(($l7 ^ \PHP_INT_MIN) < ($l8 ^ \PHP_INT_MIN)))) { goto B1767; }
$t535 = namespace\__loadI32((($l4 + ((($l7 * 80) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 56);
F410::run(($l9 + 824) & 0xFFFFFFFF, 1247432, $t535);
$l7 = (namespace\__loadI32((((($l1 + (((($l29 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF) + 4294967292) & 0xFFFFFFFF)));
if ((((namespace\__loadI64($l9 + 1128)) === 0))) { goto B1974; }
namespace\f80($l1);
B1974:
if ((!(($l7 ^ \PHP_INT_MIN) < ($l8 ^ \PHP_INT_MIN)))) { goto B1766; }
$l7 = (namespace\__loadI32((($l4 + ((($l7 * 80) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 56));
$t541 = namespace\__loadI64($l9 + 1200);
F2627::run($l4, $l8, $t541);
F410::run(($l9 + 824) & 0xFFFFFFFF, 1246112, $l7);
F414::run(($l9 + 824) & 0xFFFFFFFF, 1247768, $l11);
namespace\f94(($l9 + 824) & 0xFFFFFFFF, 1068933, 3);
F415::run($l17, $l19, ($l9 + 824) & 0xFFFFFFFF);
$l30 = ($l19 << (32 & 63)) | 1;
goto B1734;
B1775:
namespace\f48(960905934, 48);
namespace\__trap();
B1774:
namespace\f48(960905934, 229);
namespace\__trap();
B1773:
namespace\f48(960905934, 277);
namespace\__trap();
B1772:
namespace\f48(960905934, 286);
namespace\__trap();
B1771:
namespace\f48(960905934, 366);
namespace\__trap();
B1770:
namespace\f45(960905934, 363);
namespace\__trap();
B1769:
namespace\f45(960905934, 361);
namespace\__trap();
B1768:
namespace\f48(960905934, 385);
namespace\__trap();
B1767:
namespace\f48(960905934, 381);
namespace\__trap();
B1766:
namespace\f48(960905934, 391);
namespace\__trap();
B1765:
namespace\__storeI64($l9 + 1448, $l3);
$l3 = (namespace\__loadI64($l9 + 1192));
$l7 = ($l3 & 0xFFFFFFFF);
namespace\__storeI64($l9 + 1264, $l8);
$l16 = (F96::run($l17));
if (((((int)(($l8 === 0))) === 0))) { goto B2033; }
$l15 = 4294967295;
goto B2032;
B2033:
$l15 = (namespace\__loadI32((((((namespace\__loadI32($l9 + 1256)) + (((($l8 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF) + 4294967292) & 0xFFFFFFFF)));
if (((($l15 >= 0x80000000 ? $l15 - 0x100000000 : $l15) < namespace\__s32(0)))) { goto B2032; }
if ((!(($l15 ^ \PHP_INT_MIN) < ($l3 ^ \PHP_INT_MIN)))) { goto B2047; }
$l23 = (namespace\__loadI32($l9 + 1184));
$l18 = ($l23 + ((($l15 * 80) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l22 = ($l18 + 24) & 0xFFFFFFFF;
$l8 = (namespace\__loadI64((($l18 + 32) & 0xFFFFFFFF)));
if (((((int)(($l8 === 0))) === 0))) { goto B2046; }
$l18 = 0;
goto B2045;
B2047:
namespace\f48(960905934, 154);
namespace\__trap();
B2046:
$l18 = (namespace\__loadI32((((((namespace\__loadI32($l22)) + (((($l8 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF) + 4294967292) & 0xFFFFFFFF)));
if ((!(($l18 ^ \PHP_INT_MIN) < ($l3 ^ \PHP_INT_MIN)))) { goto B2044; }
$l18 = ($l23 + ((($l18 * 80) & 0xFFFFFFFF))) & 0xFFFFFFFF;
namespace\__storeI32($l18 + 72, $l16);
$l18 = (namespace\__loadI32($l18 + 56));
B2045:
F959::run($l22, $l7);
goto B2031;
B2044:
namespace\f48(960905934, 176);
namespace\__trap();
B2032:
$l8 = (namespace\__loadI64($l9 + 1120));
if (((((int)(($l8 === 0))) === 0))) { goto B2081; }
$l18 = 0;
goto B2080;
B2081:
$l18 = (namespace\__loadI32((((((namespace\__loadI32($l9 + 1112)) + (((($l8 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF) + 4294967292) & 0xFFFFFFFF)));
if ((!(($l18 ^ \PHP_INT_MIN) < ($l3 ^ \PHP_INT_MIN)))) { goto B2030; }
$l18 = ((namespace\__loadI32($l9 + 1184)) + ((($l18 * 80) & 0xFFFFFFFF))) & 0xFFFFFFFF;
namespace\__storeI32($l18 + 72, $l16);
$l18 = (namespace\__loadI32($l18 + 56));
B2080:
namespace\__storeI32((namespace\f69(($l9 + 1112) & 0xFFFFFFFF, 4, 1921811869)), $l7);
B2031:
namespace\__zero24($l1);
namespace\__storeI64($l9 + 944, (namespace\__loadI64($l2)));
namespace\__storeI64($l9 + 952, (namespace\__loadI64($l2 + 8)));
$l8 = (namespace\__loadI64($l2 + 16));
namespace\__storeI64($l9 + 960, $l8);
if ((($l8 > 0))) { goto B2114; }
if ((($l8 !== -5764607523034234880))) { goto B2113; }
B2114:
namespace\f115(($l9 + 944) & 0xFFFFFFFF);
B2113:
namespace\__storeI32($l9 + 1004, $l12);
namespace\__storeI32($l9 + 1000, $l16);
namespace\__storeI32($l9 + 1008, $l15);
namespace\__storeF64($l9 + 992, $l44);
namespace\__storeI32($l9 + 1016, 0);
namespace\__storeI32($l9 + 1012, $l18);
namespace\__storeI328($l9 + 1020, (namespace\__loadI328U($l2 + 36)));
$t570 = namespace\f69(($l9 + 1184) & 0xFFFFFFFF, 80, 1921811869);
namespace\__copy($__bloodpdfEngineM, $t570, ($l9 + 944) & 0xFFFFFFFF, 80);
namespace\__storeI32((namespace\f69(($l9 + 1256) & 0xFFFFFFFF, 4, 1921811869)), $l7);
namespace\__storeI328((namespace\f69(($l9 + 1440) & 0xFFFFFFFF, 1, 1921811869)), $l4);
continue 1;
B2030:
break;
}
namespace\f48(960905934, 134);
namespace\__trap();
B1734:
$l20 = 0;
$l29 = (namespace\__loadI64($l0 + 576));
if (((($l29 ^ \PHP_INT_MIN) < (2 ^ \PHP_INT_MIN)))) { goto B2144; }
$l14 = (namespace\f266($l29, 4, 1989836307));
namespace\__zero24($l9 + 1112);
$l7 = ($l9 + 1256) & 0xFFFFFFFF;
$l8 = $l29;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
namespace\__zero24($l7);
if ((($l8 === 0))) { goto B2156; }
$l7 = (namespace\f69(($l9 + 1112) & 0xFFFFFFFF, 24, 1989836307));
namespace\__zero24($l7);
$l8 = (\is_int($v64 = $l8 + -1) ? $v64 : namespace\__add64($l8, -1));
$l7 = (namespace\f69(($l9 + 1256) & 0xFFFFFFFF, 24, 1989836307));
continue 1;
}
B2156:
$l13 = (namespace\__loadI64($l9 + 1264));
$l15 = ($l13 & 0xFFFFFFFF);
$l6 = (namespace\__loadI64($l0 + 368));
$l16 = ($l14 & 0xFFFFFFFF);
$l11 = 0;
$l1 = (namespace\__loadI32($l9 + 1256));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l11 === $l6))) { goto B2188; }
$t583 = namespace\__loadI64($l0 + 368);
if ((!(($l11 ^ \PHP_INT_MIN) < ($t583 ^ \PHP_INT_MIN)))) { goto B2184; }
$l28 = (\is_int($v64 = $l11 + 1) ? $v64 : namespace\__add64($l11, 1));
$t585 = namespace\__loadI32($l0 + 360);
$l2 = namespace\__mul32((($l11 & 0xFFFFFFFF)), 40);
$l27 = (namespace\__loadI64((($t585 + $l2) & 0xFFFFFFFF) + 8));
$l8 = 0;
$l7 = 0;
$l3 = $l11;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l27 !== $l8))) { goto B2206; }
$l11 = $l28;
continue 2;
B2206:
$t588 = namespace\__loadI64($l0 + 368);
if ((!(($l11 ^ \PHP_INT_MIN) < ($t588 ^ \PHP_INT_MIN)))) { goto B2185; }
$l4 = ((namespace\__loadI32($l0 + 360)) + $l2) & 0xFFFFFFFF;
$t591 = namespace\__loadI64($l4 + 8);
if ((!(($l8 ^ \PHP_INT_MIN) < ($t591 ^ \PHP_INT_MIN)))) { goto B2186; }
$l4 = (namespace\__loadI32((((namespace\__loadI32($l4)) + $l7) & 0xFFFFFFFF)));
if ((($l4 >= $l15))) { goto B2187; }
namespace\__storeI64((namespace\f69(($l1 + ((($l4 * 24) & 0xFFFFFFFF))) & 0xFFFFFFFF, 8, 2263002861)), $l3);
$l8 = (\is_int($v64 = $l8 + 1) ? $v64 : namespace\__add64($l8, 1));
$l7 = ($l7 + 4) & 0xFFFFFFFF;
$l3 = (\is_int($v64 = $l3 + 4294967296) ? $v64 : namespace\__add64($l3, 4294967296));
continue 1;
}
break;
}
B2188:
$l20 = (F96::run($l17));
namespace\__storeI32($l16, $l20);
$l8 = (\is_int($v64 = $l29 + -1) ? $v64 : namespace\__add64($l29, -1));
$l4 = ($l29 & 0xFFFFFFFF);
$l7 = (((($l4 * 112) & 0xFFFFFFFF)) + 4294967184) & 0xFFFFFFFF;
$l15 = (((((($l4 * 24) & 0xFFFFFFFF)) + $l1) & 0xFFFFFFFF) + 4294967280) & 0xFFFFFFFF;
$l4 = ((((($l4 << (2 & 31)) & 0xFFFFFFFF) + $l16) & 0xFFFFFFFF) + 4294967292) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((namespace\__ltu64(1, ((\is_int($v64 = $l8 + 1) ? $v64 : namespace\__add64($l8, 1)))))) { goto B2253; }
$l7 = ($l16 + 4) & 0xFFFFFFFF;
$l6 = (namespace\__loadI64($l9 + 1120));
$l12 = ($l6 & 0xFFFFFFFF);
$l18 = (namespace\__loadI32($l9 + 1112));
$l4 = 112;
$l8 = 1;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l29 === $l8))) { goto B2250; }
$t602 = namespace\__loadI64($l0 + 576);
if ((!(($l8 ^ \PHP_INT_MIN) < ($t602 ^ \PHP_INT_MIN)))) { goto B2247; }
$l2 = ((namespace\__loadI32($l0 + 568)) + $l4) & 0xFFFFFFFF;
$l15 = (namespace\__loadI32($l7));
if (($l15)) { goto B2274; }
$l3 = (namespace\__loadI64((($l2 + 16) & 0xFFFFFFFF)));
$t608 = namespace\__loadI64((($l2 + 8) & 0xFFFFFFFF));
$l15 = (int)(($l3 < -6917529027641081856));
if ((((($l15) ? (((($l3 >> 56) & 255)) & 31) : $t608) !== 2))) { goto B2273; }
$t610 = namespace\__loadI32($l2);
if (((namespace\f21(($l15) ? $l2 : $t610, 1062334, 2)))) { goto B2273; }
$l15 = (namespace\__loadI32((($l2 + 96) & 0xFFFFFFFF)));
if ((!(($l15 ^ \PHP_INT_MIN) < ($l29 ^ \PHP_INT_MIN)))) { goto B2248; }
if ((((namespace\__loadI32((($l16 + (($l15 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF))) === 0))) { goto B2273; }
$l15 = (F96::run($l17));
namespace\__storeI32($l7, $l15);
B2274:
$l2 = (namespace\__loadI32((($l2 + 96) & 0xFFFFFFFF)));
if ((($l2 >= $l12))) { goto B2249; }
F959::run(($l18 + ((($l2 * 24) & 0xFFFFFFFF))) & 0xFFFFFFFF, $l15);
B2273:
$l8 = (\is_int($v64 = $l8 + 1) ? $v64 : namespace\__add64($l8, 1));
$l4 = ($l4 + 112) & 0xFFFFFFFF;
$l7 = ($l7 + 4) & 0xFFFFFFFF;
continue 1;
}
B2253:
$t620 = namespace\__loadI64($l0 + 576);
if ((!(($l8 ^ \PHP_INT_MIN) < ($t620 ^ \PHP_INT_MIN)))) { goto B2243; }
$l12 = 0;
$l2 = ((namespace\__loadI32($l0 + 568)) + $l7) & 0xFFFFFFFF;
$l3 = (namespace\__loadI64((($l2 + 16) & 0xFFFFFFFF)));
$t624 = namespace\__loadI64((($l2 + 8) & 0xFFFFFFFF));
$l18 = (int)(($l3 < -6917529027641081856));
if ((((($l18) ? (((($l3 >> 56) & 255)) & 31) : $t624) !== 2))) { goto B2318; }
$t626 = namespace\__loadI32($l2);
$l18 = ($l18) ? $l2 : $t626;
if ((((namespace\f21($l18, 1062185, 2)) === 0))) { goto B2317; }
if (((namespace\f21($l18, 1062334, 2)))) { goto B2318; }
$l12 = (namespace\__loadI328U((($l2 + 108) & 0xFFFFFFFF))) ^ 1;
B2318:
if ((($l8 === 1))) { goto B2317; }
if (($l12 & 1)) { goto B2317; }
if ((!(($l8 ^ \PHP_INT_MIN) < ($l13 ^ \PHP_INT_MIN)))) { goto B2244; }
if ((((namespace\__loadI64($l15)) !== 0))) { goto B2317; }
if ((((namespace\__loadI32($l4)) === 0))) { goto B2316; }
B2317:
namespace\__storeI32($l4, (F96::run($l17)));
if ((($l8 === 1))) { goto B2316; }
$t641 = namespace\__loadI64($l0 + 576);
if ((!(($l8 ^ \PHP_INT_MIN) < ($t641 ^ \PHP_INT_MIN)))) { goto B2245; }
$l2 = (namespace\__loadI32((((((namespace\__loadI32($l0 + 568)) + $l7) & 0xFFFFFFFF) + 96) & 0xFFFFFFFF)));
if ((!(($l2 ^ \PHP_INT_MIN) < ($l29 ^ \PHP_INT_MIN)))) { goto B2246; }
namespace\__storeI32((($l16 + (($l2 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), 1);
B2316:
$l15 = ($l15 + 4294967272) & 0xFFFFFFFF;
$l4 = ($l4 + 4294967292) & 0xFFFFFFFF;
$l7 = ($l7 + 4294967184) & 0xFFFFFFFF;
$l8 = (\is_int($v64 = $l8 + -1) ? $v64 : namespace\__add64($l8, -1));
continue 1;
}
B2250:
if ((((namespace\__loadI328U($l0 + 866)) !== 1))) { goto B2372; }
F403::run($l0);
$l8 = (namespace\__loadI6432U($l0 + 480));
if (((((int)(($l8 === 0))) === 0))) { goto B2378; }
$l7 = 0;
goto B2377;
B2378:
$l7 = ((namespace\f266($l8, 8, 1989836307)) & 0xFFFFFFFF);
B2377:
if ((((namespace\__loadI64($l0 + 656)) === 0))) { goto B2389; }
namespace\f80((namespace\__loadI6432U($l0 + 640)));
B2389:
namespace\__store24($l0 + 640, $l8, $l8, $l7);
B2372:
$l19 = (($l9 + 1184) & 0xFFFFFFFF) | 4;
$t654 = namespace\__loadI328U($l0 + 560);
$l21 = (200 >> ($t654 & 31)) & 1;
$l28 = 1;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l27 = $l28;
if ((($l27 === $l29))) { goto B2416; }
$l28 = (\is_int($v64 = $l27 + 1) ? $v64 : namespace\__add64($l27, 1));
$l4 = ($l27 & 0xFFFFFFFF);
$l12 = ($l16 + (($l4 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
if ((((namespace\__loadI32($l12)) === 0))) { continue 1; }
$t658 = namespace\__loadI64($l0 + 576);
if ((!(($l27 ^ \PHP_INT_MIN) < ($t658 ^ \PHP_INT_MIN)))) { goto B2415; }
$l7 = ((namespace\__loadI32($l0 + 568)) + ((($l4 * 112) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l2 = (namespace\__loadI32($l7 + 96));
if ((!(($l2 ^ \PHP_INT_MIN) < ($l29 ^ \PHP_INT_MIN)))) { goto B2414; }
namespace\__storeI64($l9 + 896, 0);
namespace\__storeI64($l9 + 904, 0);
namespace\__storeI64($l9 + 912, 0);
$l2 = (namespace\__loadI32((($l16 + (($l2 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)));
namespace\f94(($l9 + 896) & 0xFFFFFFFF, 1089434, 25);
$t664 = namespace\__loadI32($l7);
$l8 = (namespace\__loadI64($l7 + 16));
$l15 = (int)(($l8 < -6917529027641081856));
$t666 = namespace\__loadI64($l7 + 8);
namespace\f94(($l9 + 896) & 0xFFFFFFFF, ($l15) ? $l7 : $t664, ($l15) ? (((($l8 >> 56) & 255)) & 31) : $t666);
namespace\f94(($l9 + 896) & 0xFFFFFFFF, 1094051, 4);
F2008::run(($l9 + 896) & 0xFFFFFFFF, $l2);
$l8 = (namespace\__loadI64($l7 + 16));
$t668 = namespace\__loadI64($l7 + 8);
$l2 = (int)(($l8 < -6917529027641081856));
if ((((($l2) ? (((($l8 >> 56) & 255)) & 31) : $t668) !== 4))) { goto B2449; }
$t670 = namespace\__loadI32($l7);
if (((namespace\f21(($l2) ? $l7 : $t670, 1058176, 4)))) { goto B2449; }
namespace\f94(($l9 + 896) & 0xFFFFFFFF, 1089525, 11);
F738::run(($l9 + 896) & 0xFFFFFFFF, $l27);
namespace\f95(($l9 + 896) & 0xFFFFFFFF, 41);
B2449:
$l8 = (namespace\__loadI64((($l7 + 40) & 0xFFFFFFFF)));
$t674 = namespace\__loadI64((($l7 + 32) & 0xFFFFFFFF));
if (((((($l8 < -6917529027641081856)) ? (((($l8 >> 56) & 255)) & 31) : $t674) === 0))) { goto B2464; }
namespace\f94(($l9 + 896) & 0xFFFFFFFF, 1092569, 6);
F1780::run(($l9 + 896) & 0xFFFFFFFF, ($l7 + 24) & 0xFFFFFFFF);
B2464:
$l8 = (namespace\__loadI64((($l7 + 64) & 0xFFFFFFFF)));
$t677 = namespace\__loadI64((($l7 + 56) & 0xFFFFFFFF));
if (((((($l8 < -6917529027641081856)) ? (((($l8 >> 56) & 255)) & 31) : $t677) === 0))) { goto B2473; }
namespace\f94(($l9 + 896) & 0xFFFFFFFF, 1093370, 7);
F1780::run(($l9 + 896) & 0xFFFFFFFF, ($l7 + 48) & 0xFFFFFFFF);
B2473:
$l8 = (namespace\__loadI64((($l7 + 88) & 0xFFFFFFFF)));
$t680 = namespace\__loadI64((($l7 + 80) & 0xFFFFFFFF));
$l2 = (int)(($l8 < -6917529027641081856));
$l3 = ($l2) ? (((($l8 >> 56) & 255)) & 31) : $t680;
if ((($l3 === 0))) { goto B2482; }
namespace\__storeI64($l9 + 1192, $l3);
namespace\__storeI32($l9 + 1188, 0);
$l15 = (int)(($l8 === 0));
namespace\__storeI64($l9 + 1200, ($l15) ? 0 : -5764607523034234880);
$t682 = namespace\__loadI32($l7 + 72);
namespace\__storeI32($l9 + 1184, ($l2) ? (($l7 + 72) & 0xFFFFFFFF) : $t682);
if (($l15)) { goto B2411; }
namespace\f115(($l9 + 1184) & 0xFFFFFFFF);
goto B2411;
B2482:
if ((($l21 === 0))) { goto B2412; }
$l8 = (namespace\__loadI64($l7 + 16));
$t686 = namespace\__loadI64($l7 + 8);
$l2 = (int)(($l8 < -6917529027641081856));
if ((((($l2) ? (((($l8 >> 56) & 255)) & 31) : $t686) !== 2))) { goto B2412; }
$t688 = namespace\__loadI32($l7);
if (((namespace\f21(($l2) ? $l7 : $t688, 1062185, 2)))) { goto B2412; }
namespace\__store24($l9 + 1184, 0, 6, 1055003);
goto B2411;
B2416:
$t691 = namespace\__loadI64($l9 + 1272);
F2628::run($l1, $l13, $t691);
$t692 = namespace\__loadI64($l9 + 1128);
F2629::run($l18, $l6, $t692);
$l3 = 0;
namespace\__zero24($l9 + 872);
namespace\f94(($l9 + 872) & 0xFFFFFFFF, 1061779, 29);
$t693 = namespace\__loadI32((($l16 + 4) & 0xFFFFFFFF));
F2008::run(($l9 + 872) & 0xFFFFFFFF, $t693);
namespace\f94(($l9 + 872) & 0xFFFFFFFF, 1061523, 24);
$l11 = (namespace\__loadI64($l0 + 368));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l3 === $l11))) { goto B2536; }
$t696 = namespace\__loadI64($l0 + 368);
if (((($l3 ^ \PHP_INT_MIN) < ($t696 ^ \PHP_INT_MIN)))) { goto B2535; }
namespace\f48(994918153, 404);
namespace\__trap();
B2536:
namespace\f80($l14 & 4294967295);
namespace\f94(($l9 + 872) & 0xFFFFFFFF, 1092156, 25);
$t698 = namespace\__loadI64($l0 + 368);
F738::run(($l9 + 872) & 0xFFFFFFFF, $t698);
namespace\f94(($l9 + 872) & 0xFFFFFFFF, 1068933, 3);
F415::run($l17, $l20, ($l9 + 872) & 0xFFFFFFFF);
if ((((namespace\__loadI328U($l0 + 866)) === 0))) { goto B2144; }
F2566::run($l0);
goto B2144;
B2535:
$l7 = (namespace\__loadI32($l0 + 360));
namespace\f95(($l9 + 872) & 0xFFFFFFFF, 32);
F738::run(($l9 + 872) & 0xFFFFFFFF, $l3);
$l2 = ($l7 + (namespace\__mul32((($l3 & 0xFFFFFFFF)), 40))) & 0xFFFFFFFF;
if (((namespace\__loadI328U($l2 + 32)))) { goto B2561; }
namespace\f94(($l9 + 872) & 0xFFFFFFFF, 1061866, 2);
B2561:
$l3 = (\is_int($v64 = $l3 + 1) ? $v64 : namespace\__add64($l3, 1));
$l8 = (namespace\__loadI64($l2 + 8));
$l7 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l8 === 0))) { goto B2572; }
namespace\f95(($l9 + 872) & 0xFFFFFFFF, 32);
$l4 = (namespace\__loadI32((((namespace\__loadI32($l2)) + $l7) & 0xFFFFFFFF)));
if ((!(($l4 ^ \PHP_INT_MIN) < ($l29 ^ \PHP_INT_MIN)))) { goto B2413; }
$t709 = namespace\__loadI32((($l16 + (($l4 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
F2008::run(($l9 + 872) & 0xFFFFFFFF, $t709);
$l8 = (\is_int($v64 = $l8 + -1) ? $v64 : namespace\__add64($l8, -1));
$l7 = ($l7 + 4) & 0xFFFFFFFF;
continue 1;
}
B2572:
if (((namespace\__loadI328U($l2 + 32)))) { continue 1; }
namespace\f95(($l9 + 872) & 0xFFFFFFFF, 93);
continue 1;
}
B2415:
namespace\f48(994918153, 246);
namespace\__trap();
B2414:
namespace\f48(994918153, 252);
namespace\__trap();
B2413:
namespace\f48(994918153, 435);
namespace\__trap();
B2412:
namespace\__storeI64($l19, 0);
namespace\__storeI64($l19 + 8, 0);
namespace\__storeI32($l19 + 16, 0);
namespace\__storeI32($l9 + 1184, 1098293);
B2411:
namespace\__storeI64($l9 + 960, (namespace\__loadI64($l9 + 1200)));
namespace\__storeI64($l9 + 952, (namespace\__loadI64($l9 + 1192)));
namespace\__storeI64($l9 + 944, (namespace\__loadI64($l9 + 1184)));
$l2 = (namespace\__loadI32($l7 + 100));
if ((($l2 > 1))) { goto B2618; }
if ((((namespace\__loadI32($l7 + 104)) > 1))) { goto B2618; }
$l8 = (namespace\__loadI64($l9 + 1200));
$t720 = namespace\__loadI64($l9 + 1192);
if (((((($l8 < -6917529027641081856)) ? (((($l8 >> 56) & 255)) & 31) : $t720) !== 0))) { goto B2618; }
if ((((namespace\__loadI64($l9 + 960)) < 1))) { goto B2617; }
namespace\f64(($l9 + 944) & 0xFFFFFFFF);
goto B2617;
B2618:
namespace\f94(($l9 + 896) & 0xFFFFFFFF, 1059257, 16);
if ((($l2 < 2))) { goto B2638; }
namespace\f94(($l9 + 896) & 0xFFFFFFFF, 1093120, 10);
F738::run(($l9 + 896) & 0xFFFFFFFF, $l2);
B2638:
$l7 = (namespace\__loadI32($l7 + 104));
if ((($l7 < 2))) { goto B2644; }
namespace\f94(($l9 + 896) & 0xFFFFFFFF, 1093131, 10);
F738::run(($l9 + 896) & 0xFFFFFFFF, $l7);
B2644:
$l8 = (namespace\__loadI64($l9 + 1200));
$t728 = namespace\__loadI64($l9 + 1192);
if (((((($l8 < -6917529027641081856)) ? (((($l8 >> 56) & 255)) & 31) : $t728) === 0))) { goto B2654; }
namespace\f94(($l9 + 896) & 0xFFFFFFFF, 1089424, 9);
$t730 = namespace\__loadI32($l9 + 944);
$l8 = (namespace\__loadI64($l9 + 960));
$l7 = (int)(($l8 < -6917529027641081856));
$t732 = namespace\__loadI64($l9 + 952);
namespace\f94(($l9 + 896) & 0xFFFFFFFF, ($l7) ? (($l9 + 944) & 0xFFFFFFFF) : $t730, ($l7) ? (((($l8 >> 56) & 255)) & 31) : $t732);
if ((($l8 >= 1))) { goto B2653; }
goto B2652;
B2654:
if ((((namespace\__loadI64($l9 + 960)) < 1))) { goto B2652; }
B2653:
namespace\f64(($l9 + 944) & 0xFFFFFFFF);
B2652:
namespace\f94(($l9 + 896) & 0xFFFFFFFF, 1068933, 3);
B2617:
namespace\f94(($l9 + 896) & 0xFFFFFFFF, 1061803, 5);
if ((!(($l27 ^ \PHP_INT_MIN) < ($l13 ^ \PHP_INT_MIN)))) { goto B2680; }
$l5 = (($l4 * 24) & 0xFFFFFFFF);
$l2 = ($l1 + $l5) & 0xFFFFFFFF;
$l3 = (namespace\__loadI64($l2 + 8));
$l8 = 0;
$l7 = 4;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l3 === $l8))) { goto B2689; }
$t739 = namespace\__loadI64($l2 + 8);
if ((!(($l8 ^ \PHP_INT_MIN) < ($t739 ^ \PHP_INT_MIN)))) { goto B2408; }
$t741 = namespace\__loadI64($l0 + 368);
$l15 = ((namespace\__loadI32($l2)) + $l7) & 0xFFFFFFFF;
$l4 = (namespace\__loadI32((($l15 + 4294967292) & 0xFFFFFFFF)));
if ((!(($l4 ^ \PHP_INT_MIN) < ($t741 ^ \PHP_INT_MIN)))) { goto B2407; }
$l4 = ((namespace\__loadI32($l0 + 360)) + ((($l4 * 40) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if ((((namespace\__loadI328U($l4 + 32)) !== 1))) { goto B2706; }
namespace\f94(($l9 + 896) & 0xFFFFFFFF, 1093221, 21);
$l15 = (namespace\__loadI32($l4 + 28));
goto B2705;
B2706:
$l11 = (namespace\__loadI6432U($l15));
namespace\f94(($l9 + 896) & 0xFFFFFFFF, 1094385, 21);
F738::run(($l9 + 896) & 0xFFFFFFFF, $l11);
$l15 = (namespace\__loadI32($l4 + 28));
if ((($l15 === 0))) { goto B2704; }
namespace\f94(($l9 + 896) & 0xFFFFFFFF, 1093142, 6);
B2705:
F2008::run(($l9 + 896) & 0xFFFFFFFF, $l15);
B2704:
namespace\f94(($l9 + 896) & 0xFFFFFFFF, 1093378, 5);
$t752 = namespace\__loadI32($l4 + 24);
F2008::run(($l9 + 896) & 0xFFFFFFFF, $t752);
namespace\f94(($l9 + 896) & 0xFFFFFFFF, 1068933, 3);
$l8 = (\is_int($v64 = $l8 + 1) ? $v64 : namespace\__add64($l8, 1));
$l7 = ($l7 + 8) & 0xFFFFFFFF;
continue 1;
}
B2689:
if ((!(($l27 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN)))) { goto B2406; }
$l4 = ($l18 + $l5) & 0xFFFFFFFF;
$l3 = (namespace\__loadI64($l4 + 8));
$l8 = 0;
$l7 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l3 === $l8))) { goto B2745; }
namespace\f95(($l9 + 896) & 0xFFFFFFFF, 32);
$t756 = namespace\__loadI64($l4 + 8);
if ((!(($l8 ^ \PHP_INT_MIN) < ($t756 ^ \PHP_INT_MIN)))) { goto B2405; }
$t759 = namespace\__loadI32((((namespace\__loadI32($l4)) + $l7) & 0xFFFFFFFF));
F2008::run(($l9 + 896) & 0xFFFFFFFF, $t759);
$l7 = ($l7 + 4) & 0xFFFFFFFF;
$l8 = (\is_int($v64 = $l8 + 1) ? $v64 : namespace\__add64($l8, 1));
continue 1;
}
B2745:
namespace\f94(($l9 + 896) & 0xFFFFFFFF, 1068767, 5);
$t760 = namespace\__loadI32($l12);
F415::run($l17, $t760, ($l9 + 896) & 0xFFFFFFFF);
if (((((namespace\__loadI64($l0 + 464)) ^ \PHP_INT_MIN) < (128 ^ \PHP_INT_MIN)))) { continue 1; }
F2566::run($l0);
continue 1;
B2680:
break;
}
namespace\f48(994918153, 326);
namespace\__trap();
B2408:
namespace\f48(994918153, 331);
namespace\__trap();
B2407:
namespace\f48(994918153, 338);
namespace\__trap();
B2406:
namespace\f48(994918153, 347);
namespace\__trap();
B2405:
namespace\f48(994918153, 357);
namespace\__trap();
B2249:
namespace\f48(994918153, 201);
namespace\__trap();
B2248:
namespace\f48(994918153, 184);
namespace\__trap();
B2247:
namespace\f48(994918153, 164);
namespace\__trap();
B2246:
namespace\f48(994918153, 144);
namespace\__trap();
B2245:
namespace\f48(994918153, 148);
namespace\__trap();
B2244:
namespace\f48(994918153, 123);
namespace\__trap();
B2243:
namespace\f48(994918153, 91);
namespace\__trap();
B2187:
namespace\f48(994918153, 60);
namespace\__trap();
B2186:
namespace\f48(994918153, 49);
namespace\__trap();
B2185:
namespace\f48(994918153, 55);
namespace\__trap();
B2184:
namespace\f48(994918153, 40);
namespace\__trap();
B2144:
$l8 = (namespace\__loadI64($l0 + 552));
$t764 = namespace\__loadI64($l0 + 544);
if (((((($l8 < -6917529027641081856)) ? (((($l8 >> 56) & 255)) & 31) : $t764) === 0))) { goto B2822; }
$l8 = (namespace\__loadI64($l0 + 552));
namespace\__storeI64($l9 + 344, $l8);
namespace\__storeI64($l9 + 336, (namespace\__loadI64($l0 + 544)));
namespace\__storeI64($l9 + 328, (namespace\__loadI64($l0 + 536)));
if ((($l8 > 0))) { goto B2835; }
if ((($l8 !== -5764607523034234880))) { goto B2821; }
B2835:
namespace\f115(($l9 + 328) & 0xFFFFFFFF);
goto B2821;
B2822:
$l8 = (namespace\__loadI64($l0 + 608));
$t772 = namespace\__loadI64($l0 + 600);
if (((((($l8 < -6917529027641081856)) ? (((($l8 >> 56) & 255)) & 31) : $t772) === 0))) { goto B2844; }
$l8 = (namespace\__loadI64($l0 + 608));
namespace\__storeI64($l9 + 344, $l8);
namespace\__storeI64($l9 + 336, (namespace\__loadI64($l0 + 600)));
namespace\__storeI64($l9 + 328, (namespace\__loadI64($l0 + 592)));
if ((($l8 > 0))) { goto B2857; }
if ((($l8 !== -5764607523034234880))) { goto B2821; }
B2857:
namespace\f115(($l9 + 328) & 0xFFFFFFFF);
goto B2821;
B2844:
namespace\__storeI64($l9 + 332, 0);
namespace\__storeI32($l9 + 328, 1098293);
namespace\__storeI64($l9 + 340, 0);
namespace\__storeI32($l9 + 348, 0);
B2821:
namespace\__storeI64($l9 + 408, (namespace\__loadI64($l9 + 344)));
namespace\__storeI64($l9 + 400, (namespace\__loadI64($l9 + 336)));
namespace\__storeI64($l9 + 392, (namespace\__loadI64($l9 + 328)));
$l4 = (namespace\__loadI32($l0 + 840));
$l7 = (namespace\__loadI32($l0 + 844));
namespace\__zero24($l9 + 944);
F410::run(($l9 + 944) & 0xFFFFFFFF, 1247744, $l7);
if (((($l30 & 255) !== 1))) { goto B2885; }
F410::run(($l9 + 944) & 0xFFFFFFFF, 1247384, (((($l30 >> 32) & 4294967295)) & 0xFFFFFFFF));
B2885:
if ((($l26 === 0))) { goto B2890; }
F410::run(($l9 + 944) & 0xFFFFFFFF, 1247960, $l26);
B2890:
if ((($l25 === 0))) { goto B2895; }
F410::run(($l9 + 944) & 0xFFFFFFFF, 1245488, $l25);
namespace\f94(($l9 + 944) & 0xFFFFFFFF, 1061182, 4);
B2895:
$l7 = (int)(($l31 === 0));
if (((($l32 & 255) !== 1))) { goto B2902; }
F410::run(($l9 + 944) & 0xFFFFFFFF, 1247720, (((($l32 >> 32) & 4294967295)) & 0xFFFFFFFF));
B2902:
if (($l7)) { goto B2907; }
F413::run(($l9 + 944) & 0xFFFFFFFF, 1248200, ($l7) ? 1299584 : $l40, $l31);
B2907:
if ((($l20 === 0))) { goto B2912; }
namespace\f94(($l9 + 944) & 0xFFFFFFFF, 1092264, 46);
F2008::run(($l9 + 944) & 0xFFFFFFFF, $l20);
namespace\f94(($l9 + 944) & 0xFFFFFFFF, 1068685, 47);
B2912:
F2436::run(($l9 + 944) & 0xFFFFFFFF, 1246136, ($l9 + 392) & 0xFFFFFFFF);
namespace\f94(($l9 + 944) & 0xFFFFFFFF, 1068933, 3);
namespace\__storeI64($l9 + 272, (namespace\__loadI64($l9 + 960)));
namespace\__storeI64($l9 + 264, (namespace\__loadI64($l9 + 952)));
namespace\__storeI64($l9 + 256, (namespace\__loadI64($l9 + 944)));
if ((((namespace\__loadI64($l9 + 408)) < 1))) { goto B2927; }
namespace\f64(($l9 + 392) & 0xFFFFFFFF);
B2927:
if (($l41)) { goto B2933; }
namespace\f80($l40);
B2933:
F415::run($l17, $l4, ($l9 + 256) & 0xFFFFFFFF);
F403::run($l0);
if ((((int)((($l10 & 255) === 0))) & $l24)) { goto B2941; }
$l7 = (namespace\__loadI32($l0 + 712));
$l3 = (namespace\__loadI6432U($l0 + 480));
$l11 = (namespace\__loadI64($l0 + 744));
$l8 = (namespace\__loadI64($l0 + 720));
namespace\f93(($l9 + 944) & 0xFFFFFFFF, namespace\__add64(($l8 << (3 & 63)), 256));
namespace\f94(($l9 + 944) & 0xFFFFFFFF, 1049796, 15);
$t801 = namespace\__loadI32($l9 + 488);
$l27 = (namespace\__loadI64($l9 + 504));
$l4 = (int)(($l27 < -6917529027641081856));
$t803 = namespace\__loadI64($l9 + 496);
namespace\f94(($l9 + 944) & 0xFFFFFFFF, ($l4) ? (($l9 + 488) & 0xFFFFFFFF) : $t801, ($l4) ? (((($l27 >> 56) & 255)) & 31) : $t803);
namespace\f95(($l9 + 944) & 0xFFFFFFFF, 124);
$t804 = namespace\__loadI32($l9 + 512);
$l27 = (namespace\__loadI64($l9 + 528));
$l4 = (int)(($l27 < -6917529027641081856));
$t806 = namespace\__loadI64($l9 + 520);
namespace\f94(($l9 + 944) & 0xFFFFFFFF, ($l4) ? $l42 : $t804, ($l4) ? (((($l27 >> 56) & 255)) & 31) : $t806);
namespace\f95(($l9 + 944) & 0xFFFFFFFF, 124);
$t807 = namespace\__loadI32($l9 + 536);
$l27 = (namespace\__loadI64($l9 + 552));
$l4 = (int)(($l27 < -6917529027641081856));
$t809 = namespace\__loadI64($l9 + 544);
namespace\f94(($l9 + 944) & 0xFFFFFFFF, ($l4) ? $l43 : $t807, ($l4) ? (((($l27 >> 56) & 255)) & 31) : $t809);
namespace\f95(($l9 + 944) & 0xFFFFFFFF, 124);
$t810 = namespace\__loadI32($l9 + 464);
$l27 = (namespace\__loadI64($l9 + 480));
$l4 = (int)(($l27 < -6917529027641081856));
$t812 = namespace\__loadI64($l9 + 472);
namespace\f94(($l9 + 944) & 0xFFFFFFFF, ($l4) ? (($l9 + 464) & 0xFFFFFFFF) : $t810, ($l4) ? (((($l27 >> 56) & 255)) & 31) : $t812);
namespace\f95(($l9 + 944) & 0xFFFFFFFF, 124);
$t813 = namespace\__loadI648U($l0 + 560);
F738::run(($l9 + 944) & 0xFFFFFFFF, $t813);
namespace\f95(($l9 + 944) & 0xFFFFFFFF, 124);
F738::run(($l9 + 944) & 0xFFFFFFFF, $l11);
namespace\f95(($l9 + 944) & 0xFFFFFFFF, 124);
F738::run(($l9 + 944) & 0xFFFFFFFF, $l3);
$l7 = (($l8 === 0)) ? 1299584 : $l7;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l8 === 0))) { goto B2989; }
$t815 = namespace\__loadI64($l7);
F2630::run(($l9 + 944) & 0xFFFFFFFF, $t815);
$l8 = (\is_int($v64 = $l8 + -1) ? $v64 : namespace\__add64($l8, -1));
$l7 = ($l7 + 8) & 0xFFFFFFFF;
continue 1;
}
B2989:
$l7 = (namespace\__loadI32($l0 + 488));
$l8 = (namespace\__loadI64($l0 + 496));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l8 === 0))) { goto B3005; }
$t819 = namespace\__loadI32($l7);
$l3 = (namespace\__loadI64((($l7 + 16) & 0xFFFFFFFF)));
$l4 = (int)(($l3 < -6917529027641081856));
$t821 = namespace\__loadI64((($l7 + 8) & 0xFFFFFFFF));
namespace\f94(($l9 + 944) & 0xFFFFFFFF, ($l4) ? $l7 : $t819, ($l4) ? (((($l3 >> 56) & 255)) & 31) : $t821);
$t822 = namespace\__loadI64((($l7 + 80) & 0xFFFFFFFF));
F2630::run(($l9 + 944) & 0xFFFFFFFF, $t822);
$l8 = (\is_int($v64 = $l8 + -1) ? $v64 : namespace\__add64($l8, -1));
$l7 = ($l7 + 104) & 0xFFFFFFFF;
continue 1;
}
B3005:
$l7 = (namespace\__loadI32($l9 + 944));
$l8 = (namespace\__loadI64($l9 + 952));
F1754::run(($l9 + 24) & 0xFFFFFFFF, (($l8 === 0)) ? 1299584 : $l7, $l8);
$l8 = (namespace\__loadI64($l9 + 32));
$l3 = (namespace\__loadI64($l9 + 24));
if ((((namespace\__loadI64($l9 + 960)) === 0))) { goto B3032; }
namespace\f80($l7);
B3032:
namespace\__storeI64($l9 + 376, $l3);
namespace\__storeI64($l9 + 384, $l8);
if ((((namespace\__loadI64($l9 + 480)) < 1))) { goto B3040; }
namespace\f64(($l9 + 464) & 0xFFFFFFFF);
B3040:
F384::run(($l9 + 488) & 0xFFFFFFFF);
namespace\f93(($l9 + 352) & 0xFFFFFFFF, 32);
F2527::run(($l9 + 352) & 0xFFFFFFFF, ($l9 + 376) & 0xFFFFFFFF);
F734::run($l9, ($l9 + 352) & 0xFFFFFFFF);
$l8 = (namespace\__loadI64($l9 + 16));
$l3 = (namespace\__loadI64($l9 + 8));
$l7 = (namespace\__loadI32($l9));
if ((((namespace\__loadI64($l0 + 632)) < 1))) { goto B3056; }
namespace\f64(($l0 + 616) & 0xFFFFFFFF);
B3056:
namespace\__store24($l0 + 616, $l8, $l3, $l7);
goto B2940;
B2941:
if ((((namespace\__loadI64($l9 + 480)) < 1))) { goto B3068; }
namespace\f64(($l9 + 464) & 0xFFFFFFFF);
B3068:
F384::run(($l9 + 488) & 0xFFFFFFFF);
B2940:
if ((((namespace\__loadI64($l0 + 648)) === 0))) { goto B3076; }
$l1 = (F96::run($l17));
$l8 = (namespace\__loadI64($l0 + 832));
$t842 = namespace\__loadI64($l0 + 696);
$l27 = (\is_int($v64 = $l8 + $t842) ? $v64 : namespace\__add64($l8, $t842));
if (((($l27 ^ \PHP_INT_MIN) < ($l8 ^ \PHP_INT_MIN)))) { goto B3082; }
$l2 = ($l0 + 712) & 0xFFFFFFFF;
$l8 = $l1;
F2141::run($l2, $l8);
$l3 = (namespace\__loadI64($l0 + 720));
if ((!(($l8 ^ \PHP_INT_MIN) < ($l3 ^ \PHP_INT_MIN)))) { goto B3092; }
$l7 = (namespace\__loadI32($l0 + 712));
if ((((namespace\__loadI64($l0 + 728)) !== 0))) { goto B3099; }
namespace\__store24($l9 + 944, 0, $l3, $l7);
F586::run(($l9 + 944) & 0xFFFFFFFF, $l3, $l3, 2601612005);
$l7 = (namespace\__loadI32($l9 + 944));
$l8 = (namespace\__loadI64($l9 + 952));
namespace\__store24($l0 + 712, (namespace\__loadI64($l9 + 960)), $l8, $l7);
B3099:
$l15 = ($l0 + 688) & 0xFFFFFFFF;
namespace\__storeI64((($l7 + (($l1 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), $l27);
$l11 = (namespace\__loadI6432U($l0 + 480));
namespace\f93(($l9 + 944) & 0xFFFFFFFF, (\is_int($v64 = $l11 * 11) ? $v64 : namespace\__mul64($l11, 11)));
namespace\f95(($l9 + 944) & 0xFFFFFFFF, 0);
F1700::run(($l9 + 944) & 0xFFFFFFFF, 0);
F727::run(($l9 + 944) & 0xFFFFFFFF, 65535);
$l3 = (((1 ^ \PHP_INT_MIN) < ($l11 ^ \PHP_INT_MIN))) ? $l11 : 1;
$l7 = 8;
$l8 = 1;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l3 === $l8))) { goto B3136; }
$t854 = namespace\__loadI64($l0 + 648);
if ((!(($l8 ^ \PHP_INT_MIN) < ($t854 ^ \PHP_INT_MIN)))) { goto B3133; }
if ((((namespace\__loadI32((((namespace\__loadI32($l0 + 640)) + $l7) & 0xFFFFFFFF))) === 0))) { goto B3133; }
namespace\f95(($l9 + 944) & 0xFFFFFFFF, 2);
$t859 = namespace\__loadI64($l0 + 648);
if ((!(($l8 ^ \PHP_INT_MIN) < ($t859 ^ \PHP_INT_MIN)))) { goto B3135; }
$t862 = namespace\__loadI6432U((((namespace\__loadI32($l0 + 640)) + $l7) & 0xFFFFFFFF));
F2630::run(($l9 + 944) & 0xFFFFFFFF, $t862);
$t863 = namespace\__loadI64($l0 + 648);
if ((!(($l8 ^ \PHP_INT_MIN) < ($t863 ^ \PHP_INT_MIN)))) { goto B3134; }
$l4 = (namespace\__loadI3216U((((((namespace\__loadI32($l0 + 640)) + $l7) & 0xFFFFFFFF) + 4) & 0xFFFFFFFF)));
goto B3132;
B3136:
namespace\__zero24($l9 + 1184);
namespace\f94(($l9 + 1184) & 0xFFFFFFFF, 1093384, 29);
F738::run(($l9 + 1184) & 0xFFFFFFFF, $l11);
namespace\f94(($l9 + 1184) & 0xFFFFFFFF, 1092311, 7);
$t867 = namespace\__loadI32($l0 + 840);
F2008::run(($l9 + 1184) & 0xFFFFFFFF, $t867);
namespace\f94(($l9 + 1184) & 0xFFFFFFFF, 1093093, 7);
$t868 = namespace\__loadI32($l0 + 848);
F2008::run(($l9 + 1184) & 0xFFFFFFFF, $t868);
$l8 = (namespace\__loadI64($l0 + 632));
$t870 = namespace\__loadI64($l0 + 624);
if (((((($l8 < -6917529027641081856)) ? (((($l8 >> 56) & 255)) & 31) : $t870) === 0))) { goto B3172; }
namespace\f94(($l9 + 1184) & 0xFFFFFFFF, 1069164, 7);
$l7 = ($l0 + 616) & 0xFFFFFFFF;
$t872 = namespace\__loadI32($l0 + 616);
$l8 = (namespace\__loadI64($l0 + 632));
$l4 = (int)(($l8 < -6917529027641081856));
$t874 = namespace\__loadI64($l0 + 624);
namespace\f94(($l9 + 1184) & 0xFFFFFFFF, ($l4) ? $l7 : $t872, ($l4) ? (((($l8 >> 56) & 255)) & 31) : $t874);
namespace\f94(($l9 + 1184) & 0xFFFFFFFF, 1069299, 3);
$t875 = namespace\__loadI32($l0 + 616);
$l8 = (namespace\__loadI64($l0 + 632));
$l4 = (int)(($l8 < -6917529027641081856));
$t877 = namespace\__loadI64($l0 + 624);
namespace\f94(($l9 + 1184) & 0xFFFFFFFF, ($l4) ? $l7 : $t875, ($l4) ? (((($l8 >> 56) & 255)) & 31) : $t877);
namespace\f94(($l9 + 1184) & 0xFFFFFFFF, 1061184, 2);
B3172:
$l7 = (namespace\__loadI32($l9 + 1184));
$l8 = (namespace\__loadI64($l9 + 1192));
$l4 = (namespace\__loadI32($l9 + 944));
$l3 = (namespace\__loadI64($l9 + 952));
F1937::run(($l9 + 1112) & 0xFFFFFFFF, (($l8 === 0)) ? 1299584 : $l7, $l8, (($l3 === 0)) ? 1299584 : $l4, $l3, 1, $l17);
if ((((namespace\__loadI64($l9 + 1200)) === 0))) { goto B3204; }
namespace\f80($l7);
B3204:
if ((((namespace\__loadI64($l9 + 960)) === 0))) { goto B3210; }
namespace\f80($l4);
B3210:
F415::run($l17, $l1, ($l9 + 1112) & 0xFFFFFFFF);
F403::run($l0);
namespace\f94($l15, 1095105, 10);
F738::run($l15, $l27);
namespace\f94($l15, 1095845, 7);
goto B43;
B3135:
namespace\f48(1300806002, 68);
namespace\__trap();
B3134:
namespace\f48(1300806002, 75);
namespace\__trap();
B3133:
namespace\f95(($l9 + 944) & 0xFFFFFFFF, 1);
$t886 = namespace\__loadI64($l0 + 720);
if ((!(($l8 ^ \PHP_INT_MIN) < ($t886 ^ \PHP_INT_MIN)))) { goto B3129; }
$t889 = namespace\__loadI64((((namespace\__loadI32($l2)) + $l7) & 0xFFFFFFFF));
F2630::run(($l9 + 944) & 0xFFFFFFFF, $t889);
$l4 = 0;
B3132:
F723::run(($l9 + 944) & 0xFFFFFFFF, $l4);
$l8 = (\is_int($v64 = $l8 + 1) ? $v64 : namespace\__add64($l8, 1));
$l7 = ($l7 + 8) & 0xFFFFFFFF;
continue 1;
}
B3129:
namespace\f48(1300806002, 86);
namespace\__trap();
B3092:
namespace\f48(1300806002, 17);
namespace\__trap();
B3082:
namespace\f45(1300806002, 5);
namespace\__trap();
B3076:
$l29 = (namespace\__loadI6432U($l0 + 480));
$l3 = (\is_int($v64 = $l29 + -1) ? $v64 : namespace\__add64($l29, -1));
if (((($l29 ^ \PHP_INT_MIN) < ($l3 ^ \PHP_INT_MIN)))) { goto B42; }
$l15 = (namespace\__loadI32($l0 + 848));
$l16 = (namespace\__loadI32($l0 + 840));
$l8 = (namespace\__loadI64($l0 + 832));
$l2 = ($l0 + 712) & 0xFFFFFFFF;
F2141::run($l2, $l3);
$t895 = namespace\__loadI64($l0 + 696);
$l28 = (\is_int($v64 = $l8 + $t895) ? $v64 : namespace\__add64($l8, $t895));
if (((($l28 ^ \PHP_INT_MIN) < ($l8 ^ \PHP_INT_MIN)))) { goto B41; }
$l17 = ($l0 + 616) & 0xFFFFFFFF;
$l4 = ($l0 + 688) & 0xFFFFFFFF;
F414::run($l4, 1245632, $l29);
namespace\f94($l4, 1098263, 21);
$l1 = ($l9 + 953) & 0xFFFFFFFF;
$l27 = 1;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l27 === $l29))) { goto B3276; }
$t898 = namespace\__loadI64($l0 + 720);
if ((!(($l27 ^ \PHP_INT_MIN) < ($t898 ^ \PHP_INT_MIN)))) { goto B40; }
$l3 = (namespace\__loadI64((((namespace\__loadI32($l2)) + (((($l27 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)));
namespace\__storeI3216($l9 + 952, 12336);
namespace\__storeI64($l9 + 944, 3472328296227680304);
$l8 = -10;
$l7 = $l1;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l8 === 0))) { goto B3291; }
$l11 = namespace\__divu64($l3, 10);
namespace\__storeI328($l7, (((namespace\__add64(((\is_int($v64 = $l11 * 246) ? $v64 : namespace\__mul64($l11, 246))), $l3)) & 0xFFFFFFFF)) | 48);
$l8 = (\is_int($v64 = $l8 + 1) ? $v64 : namespace\__add64($l8, 1));
$l7 = ($l7 + 4294967295) & 0xFFFFFFFF;
$l3 = $l11;
continue 1;
}
B3291:
namespace\f205($l4, ($l9 + 944) & 0xFFFFFFFF, 10);
namespace\f94($l4, 1098252, 10);
$l27 = (\is_int($v64 = $l27 + 1) ? $v64 : namespace\__add64($l27, 1));
continue 1;
}
B3276:
F414::run($l4, 1246016, $l29);
F410::run($l4, 1246064, $l16);
F410::run($l4, 1246640, $l15);
$l8 = (namespace\__loadI64($l0 + 632));
$t904 = namespace\__loadI64($l0 + 624);
if (((((($l8 < -6917529027641081856)) ? (((($l8 >> 56) & 255)) & 31) : $t904) === 0))) { goto B3313; }
namespace\f94($l4, 1069164, 7);
$t906 = namespace\__loadI32($l0 + 616);
$l8 = (namespace\__loadI64($l0 + 632));
$l7 = (int)(($l8 < -6917529027641081856));
$l2 = ($l7) ? $l17 : $t906;
$t908 = namespace\__loadI64($l0 + 624);
$l8 = ($l7) ? (((($l8 >> 56) & 255)) & 31) : $t908;
namespace\f94($l4, $l2, $l8);
namespace\f94($l4, 1069299, 3);
namespace\f94($l4, $l2, $l8);
namespace\f94($l4, 1061184, 2);
B3313:
F414::run($l4, 1248344, $l28);
namespace\f94($l4, 1095845, 7);
B43:
$__bloodpdfEngineG0 = ($l9 + 1488) & 0xFFFFFFFF;
return;
B42:
namespace\f45(836587223, 3);
namespace\__trap();
B41:
namespace\f45(836587223, 7);
namespace\__trap();
B40:
namespace\f48(836587223, 30);
namespace\__trap();
}
}
