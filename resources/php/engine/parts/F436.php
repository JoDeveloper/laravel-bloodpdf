<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F436 {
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
if ((!(((F101::run($l0)) ^ \PHP_INT_MIN) < (16777217 ^ \PHP_INT_MIN)))) { goto B43; }
if (((namespace\__loadI328U($l0 + 867)))) { goto B47; }
F415::run(($l9 + 632) & 0xFFFFFFFF, $l0, $l2, $l3, $l4, $l7, $l8);
F2521::run(($l9 + 632) & 0xFFFFFFFF);
B47:
$t4 = F101::run($l0);
if ((((16777216 ^ \PHP_INT_MIN) < ($t4 ^ \PHP_INT_MIN)))) { goto B43; }
namespace\__copy($__bloodpdfEngineM, ($l9 + 488) & 0xFFFFFFFF, $l1, 144);
F349::run(($l9 + 488) & 0xFFFFFFFF);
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
$l2 = 1061667;
$l3 = 20;
$l12 = 1061688;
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
$l2 = 1061667;
$l3 = 20;
$l12 = 1061688;
$l13 = 0;
$l14 = 17;
if ((($l8 < 1))) { goto B78; }
namespace\f64(($l9 + 944) & 0xFFFFFFFF);
goto B78;
B93:
namespace\f97(($l9 + 752) & 0xFFFFFFFF, 28);
namespace\f97(($l9 + 728) & 0xFFFFFFFF, 28);
namespace\f98(($l9 + 728) & 0xFFFFFFFF, 1088003, 2);
$l2 = 0;
$l8 = 4;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l8 === 0))) { goto B194; }
$t56 = namespace\__loadI32($l9 + 944);
$t58 = namespace\__loadI328U(((((((namespace\__loadI64($l9 + 960)) < -6917529027641081856)) ? (($l9 + 944) & 0xFFFFFFFF) : $t56) + $l2) & 0xFFFFFFFF));
namespace\f99(($l9 + 752) & 0xFFFFFFFF, $t58);
$t59 = namespace\__loadI32($l9 + 944);
$t61 = namespace\__loadI328U(((((((namespace\__loadI64($l9 + 960)) < -6917529027641081856)) ? (($l9 + 944) & 0xFFFFFFFF) : $t59) + $l2) & 0xFFFFFFFF));
namespace\f99(($l9 + 728) & 0xFFFFFFFF, $t61);
$l8 = (\is_int($v64 = $l8 + -1) ? $v64 : namespace\__add64($l8, -1));
$l2 = ($l2 + 1) & 0xFFFFFFFF;
continue 1;
}
B194:
namespace\f99(($l9 + 752) & 0xFFFFFFFF, 45);
$t62 = namespace\__loadI32($l9 + 944);
$t64 = namespace\__loadI328U(((((namespace\__loadI64($l9 + 960)) < -6917529027641081856)) ? $l15 : (($t62 + 5) & 0xFFFFFFFF)));
namespace\f99(($l9 + 752) & 0xFFFFFFFF, $t64);
$t65 = namespace\__loadI32($l9 + 944);
$t67 = namespace\__loadI328U(((((namespace\__loadI64($l9 + 960)) < -6917529027641081856)) ? $l16 : (($t65 + 6) & 0xFFFFFFFF)));
namespace\f99(($l9 + 752) & 0xFFFFFFFF, $t67);
$t68 = namespace\__loadI32($l9 + 944);
$t70 = namespace\__loadI328U(((((namespace\__loadI64($l9 + 960)) < -6917529027641081856)) ? $l15 : (($t68 + 5) & 0xFFFFFFFF)));
namespace\f99(($l9 + 728) & 0xFFFFFFFF, $t70);
$t71 = namespace\__loadI32($l9 + 944);
$t73 = namespace\__loadI328U(((((namespace\__loadI64($l9 + 960)) < -6917529027641081856)) ? $l16 : (($t71 + 6) & 0xFFFFFFFF)));
namespace\f99(($l9 + 728) & 0xFFFFFFFF, $t73);
namespace\f99(($l9 + 752) & 0xFFFFFFFF, 45);
$t74 = namespace\__loadI32($l9 + 944);
$t76 = namespace\__loadI328U(((((namespace\__loadI64($l9 + 960)) < -6917529027641081856)) ? $l17 : (($t74 + 8) & 0xFFFFFFFF)));
namespace\f99(($l9 + 752) & 0xFFFFFFFF, $t76);
$t77 = namespace\__loadI32($l9 + 944);
$t79 = namespace\__loadI328U(((((namespace\__loadI64($l9 + 960)) < -6917529027641081856)) ? $l12 : (($t77 + 9) & 0xFFFFFFFF)));
namespace\f99(($l9 + 752) & 0xFFFFFFFF, $t79);
$t80 = namespace\__loadI32($l9 + 944);
$t82 = namespace\__loadI328U(((((namespace\__loadI64($l9 + 960)) < -6917529027641081856)) ? $l17 : (($t80 + 8) & 0xFFFFFFFF)));
namespace\f99(($l9 + 728) & 0xFFFFFFFF, $t82);
$t83 = namespace\__loadI32($l9 + 944);
$t85 = namespace\__loadI328U(((((namespace\__loadI64($l9 + 960)) < -6917529027641081856)) ? $l12 : (($t83 + 9) & 0xFFFFFFFF)));
namespace\f99(($l9 + 728) & 0xFFFFFFFF, $t85);
namespace\f99(($l9 + 752) & 0xFFFFFFFF, 84);
$t86 = namespace\__loadI32($l9 + 944);
$t88 = namespace\__loadI328U(((((namespace\__loadI64($l9 + 960)) < -6917529027641081856)) ? $l18 : (($t86 + 11) & 0xFFFFFFFF)));
namespace\f99(($l9 + 752) & 0xFFFFFFFF, $t88);
$t89 = namespace\__loadI32($l9 + 944);
$t91 = namespace\__loadI328U(((((namespace\__loadI64($l9 + 960)) < -6917529027641081856)) ? $l19 : (($t89 + 12) & 0xFFFFFFFF)));
namespace\f99(($l9 + 752) & 0xFFFFFFFF, $t91);
$t92 = namespace\__loadI32($l9 + 944);
$t94 = namespace\__loadI328U(((((namespace\__loadI64($l9 + 960)) < -6917529027641081856)) ? $l18 : (($t92 + 11) & 0xFFFFFFFF)));
namespace\f99(($l9 + 728) & 0xFFFFFFFF, $t94);
$t95 = namespace\__loadI32($l9 + 944);
$t97 = namespace\__loadI328U(((((namespace\__loadI64($l9 + 960)) < -6917529027641081856)) ? $l19 : (($t95 + 12) & 0xFFFFFFFF)));
namespace\f99(($l9 + 728) & 0xFFFFFFFF, $t97);
namespace\f99(($l9 + 752) & 0xFFFFFFFF, 58);
$t98 = namespace\__loadI32($l9 + 944);
$t100 = namespace\__loadI328U(((((namespace\__loadI64($l9 + 960)) < -6917529027641081856)) ? $l20 : (($t98 + 14) & 0xFFFFFFFF)));
namespace\f99(($l9 + 752) & 0xFFFFFFFF, $t100);
$t101 = namespace\__loadI32($l9 + 944);
$t103 = namespace\__loadI328U(((((namespace\__loadI64($l9 + 960)) < -6917529027641081856)) ? $l21 : (($t101 + 15) & 0xFFFFFFFF)));
namespace\f99(($l9 + 752) & 0xFFFFFFFF, $t103);
$t104 = namespace\__loadI32($l9 + 944);
$t106 = namespace\__loadI328U(((((namespace\__loadI64($l9 + 960)) < -6917529027641081856)) ? $l20 : (($t104 + 14) & 0xFFFFFFFF)));
namespace\f99(($l9 + 728) & 0xFFFFFFFF, $t106);
$t107 = namespace\__loadI32($l9 + 944);
$t109 = namespace\__loadI328U(((((namespace\__loadI64($l9 + 960)) < -6917529027641081856)) ? $l21 : (($t107 + 15) & 0xFFFFFFFF)));
namespace\f99(($l9 + 728) & 0xFFFFFFFF, $t109);
namespace\f99(($l9 + 752) & 0xFFFFFFFF, 58);
$t110 = namespace\__loadI32($l9 + 944);
$t112 = namespace\__loadI328U(((((namespace\__loadI64($l9 + 960)) < -6917529027641081856)) ? $l1 : (($t110 + 17) & 0xFFFFFFFF)));
namespace\f99(($l9 + 752) & 0xFFFFFFFF, $t112);
$t113 = namespace\__loadI32($l9 + 944);
$t115 = namespace\__loadI328U(((((namespace\__loadI64($l9 + 960)) < -6917529027641081856)) ? $l23 : (($t113 + 18) & 0xFFFFFFFF)));
namespace\f99(($l9 + 752) & 0xFFFFFFFF, $t115);
$t116 = namespace\__loadI32($l9 + 944);
$t118 = namespace\__loadI328U(((((namespace\__loadI64($l9 + 960)) < -6917529027641081856)) ? $l1 : (($t116 + 17) & 0xFFFFFFFF)));
namespace\f99(($l9 + 728) & 0xFFFFFFFF, $t118);
$t119 = namespace\__loadI32($l9 + 944);
$t121 = namespace\__loadI328U(((((namespace\__loadI64($l9 + 960)) < -6917529027641081856)) ? $l23 : (($t119 + 18) & 0xFFFFFFFF)));
namespace\f99(($l9 + 728) & 0xFFFFFFFF, $t121);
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
namespace\f99(($l9 + 752) & 0xFFFFFFFF, $l15);
$t139 = namespace\__loadI32($l9 + 944);
$t141 = namespace\__loadI328U(((((namespace\__loadI64($l9 + 960)) < -6917529027641081856)) ? $l16 : (($t139 + 20) & 0xFFFFFFFF)));
namespace\f99(($l9 + 752) & 0xFFFFFFFF, $t141);
$t142 = namespace\__loadI32($l9 + 944);
$t144 = namespace\__loadI328U(((((namespace\__loadI64($l9 + 960)) < -6917529027641081856)) ? $l17 : (($t142 + 21) & 0xFFFFFFFF)));
namespace\f99(($l9 + 752) & 0xFFFFFFFF, $t144);
namespace\f99(($l9 + 752) & 0xFFFFFFFF, 58);
$t145 = namespace\__loadI32($l9 + 944);
$t147 = namespace\__loadI328U(((((namespace\__loadI64($l9 + 960)) < -6917529027641081856)) ? $l12 : (($t145 + 23) & 0xFFFFFFFF)));
namespace\f99(($l9 + 752) & 0xFFFFFFFF, $t147);
$t148 = namespace\__loadI32($l9 + 944);
$t150 = namespace\__loadI328U(((((namespace\__loadI64($l9 + 960)) < -6917529027641081856)) ? $l18 : (($t148 + 24) & 0xFFFFFFFF)));
namespace\f99(($l9 + 752) & 0xFFFFFFFF, $t150);
namespace\f99(($l9 + 728) & 0xFFFFFFFF, $l15);
$t151 = namespace\__loadI32($l9 + 944);
$t153 = namespace\__loadI328U(((((namespace\__loadI64($l9 + 960)) < -6917529027641081856)) ? $l16 : (($t151 + 20) & 0xFFFFFFFF)));
namespace\f99(($l9 + 728) & 0xFFFFFFFF, $t153);
$t154 = namespace\__loadI32($l9 + 944);
$t156 = namespace\__loadI328U(((((namespace\__loadI64($l9 + 960)) < -6917529027641081856)) ? $l17 : (($t154 + 21) & 0xFFFFFFFF)));
namespace\f99(($l9 + 728) & 0xFFFFFFFF, $t156);
$l2 = 39;
namespace\f99(($l9 + 728) & 0xFFFFFFFF, 39);
$t157 = namespace\__loadI32($l9 + 944);
$t159 = namespace\__loadI328U(((((namespace\__loadI64($l9 + 960)) < -6917529027641081856)) ? $l12 : (($t157 + 23) & 0xFFFFFFFF)));
namespace\f99(($l9 + 728) & 0xFFFFFFFF, $t159);
$t160 = namespace\__loadI32($l9 + 944);
$l8 = (namespace\__loadI64($l9 + 960));
$l1 = (namespace\__loadI328U(((($l8 < -6917529027641081856)) ? $l18 : (($t160 + 24) & 0xFFFFFFFF))));
if ((($l8 < 1))) { goto B384; }
namespace\f64(($l9 + 944) & 0xFFFFFFFF);
B384:
namespace\f99(($l9 + 728) & 0xFFFFFFFF, $l1);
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
namespace\f99(($l9 + 752) & 0xFFFFFFFF, 90);
B297:
namespace\f99(($l9 + 728) & 0xFFFFFFFF, $l2);
F709::run(($l9 + 208) & 0xFFFFFFFF, ($l9 + 752) & 0xFFFFFFFF);
$l8 = (namespace\__loadI64($l9 + 224));
$l3 = (namespace\__loadI64($l9 + 216));
$l2 = (namespace\__loadI32($l9 + 208));
F709::run(($l9 + 184) & 0xFFFFFFFF, ($l9 + 728) & 0xFFFFFFFF);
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
if ((($l24 === 0))) { goto B457; }
$l27 = 0;
$l15 = 1299392;
goto B456;
B457:
$t178 = namespace\__loadI32($l0 + 488);
$l27 = (namespace\__loadI64($l0 + 496));
$l15 = (($l27 === 0)) ? 1299392 : $t178;
B456:
$l7 = (namespace\__loadI328U($l0 + 560));
namespace\__fill($__bloodpdfEngineM, ($l9 + 944) & 0xFFFFFFFF, 0, 56);
$l8 = (namespace\__loadI64($l9 + 600));
$t182 = namespace\__loadI64($l9 + 592);
$l4 = (int)(($l8 < -6917529027641081856));
$l3 = ($l4) ? (((($l8 >> 56) & 255)) & 31) : $t182;
if ((($l3 === 0))) { goto B473; }
namespace\__storeI64($l9 + 1424, $l3);
namespace\__storeI32($l9 + 1420, 0);
$l2 = (int)(($l8 === 0));
namespace\__storeI64($l9 + 1432, ($l2) ? 0 : -5764607523034234880);
$t184 = namespace\__loadI32($l9 + 584);
namespace\__storeI32($l9 + 1416, ($l4) ? (($l9 + 584) & 0xFFFFFFFF) : $t184);
if (($l2)) { goto B472; }
namespace\f73(($l9 + 1416) & 0xFFFFFFFF);
goto B472;
B473:
namespace\__store24($l9 + 1416, 0, 14, 1088935);
B472:
$l3 = (namespace\__loadI64($l9 + 1432));
$l8 = (namespace\__loadI64($l9 + 624));
$t188 = namespace\__loadI64($l9 + 616);
$l4 = (int)(($l8 < -6917529027641081856));
$l11 = ($l4) ? (((($l8 >> 56) & 255)) & 31) : $t188;
if ((($l11 === 0))) { goto B500; }
namespace\__storeI64($l9 + 1400, $l11);
namespace\__storeI32($l9 + 1396, 0);
$l2 = (int)(($l8 === 0));
namespace\__storeI64($l9 + 1408, ($l2) ? 0 : -5764607523034234880);
$t190 = namespace\__loadI32($l9 + 608);
namespace\__storeI32($l9 + 1392, ($l4) ? (($l9 + 608) & 0xFFFFFFFF) : $t190);
if (($l2)) { goto B499; }
namespace\f73(($l9 + 1392) & 0xFFFFFFFF);
goto B499;
B500:
namespace\__store24($l9 + 1392, 0, 27, 1089881);
B499:
$l8 = (namespace\__loadI64($l9 + 1408));
namespace\f97(($l9 + 1440) & 0xFFFFFFFF, 2048);
namespace\f98(($l9 + 1440) & 0xFFFFFFFF, 1091272, 17);
namespace\f99(($l9 + 1440) & 0xFFFFFFFF, 239);
namespace\f99(($l9 + 1440) & 0xFFFFFFFF, 187);
namespace\f99(($l9 + 1440) & 0xFFFFFFFF, 191);
namespace\f98(($l9 + 1440) & 0xFFFFFFFF, 1097439, 34);
namespace\f98(($l9 + 1440) & 0xFFFFFFFF, 1097517, 37);
namespace\f98(($l9 + 1440) & 0xFFFFFFFF, 1097619, 67);
namespace\f98(($l9 + 1440) & 0xFFFFFFFF, 1097986, 32);
namespace\f98(($l9 + 1440) & 0xFFFFFFFF, 1097834, 47);
namespace\f98(($l9 + 1440) & 0xFFFFFFFF, 1097882, 44);
namespace\f98(($l9 + 1440) & 0xFFFFFFFF, 1091849, 43);
$l4 = ($l7 + 4294967295) & 0xFFFFFFFF;
if (((($l4 & 255) > 5))) { goto B539; }
namespace\f98(($l9 + 1440) & 0xFFFFFFFF, 1091798, 50);
goto B538;
B539:
if (((($l7 & 255) !== 7))) { goto B538; }
namespace\f98(($l9 + 1440) & 0xFFFFFFFF, 1091745, 52);
B538:
namespace\f98(($l9 + 1440) & 0xFFFFFFFF, 1097753, 2);
$l11 = (namespace\__loadI64($l9 + 504));
$t196 = namespace\__loadI64($l9 + 496);
if (((((($l11 < -6917529027641081856)) ? (((($l11 >> 56) & 255)) & 31) : $t196) === 0))) { goto B551; }
namespace\f98(($l9 + 1440) & 0xFFFFFFFF, 1068835, 51);
F1012::run(($l9 + 1440) & 0xFFFFFFFF, ($l9 + 488) & 0xFFFFFFFF);
namespace\f98(($l9 + 1440) & 0xFFFFFFFF, 1097169, 31);
B551:
$l11 = (namespace\__loadI64($l9 + 528));
$t199 = namespace\__loadI64($l9 + 520);
if (((((($l11 < -6917529027641081856)) ? (((($l11 >> 56) & 255)) & 31) : $t199) === 0))) { goto B561; }
namespace\f98(($l9 + 1440) & 0xFFFFFFFF, 1068214, 32);
F1012::run(($l9 + 1440) & 0xFFFFFFFF, ($l9 + 512) & 0xFFFFFFFF);
namespace\f98(($l9 + 1440) & 0xFFFFFFFF, 1095982, 33);
B561:
$l11 = (namespace\__loadI64($l9 + 552));
$t202 = namespace\__loadI64($l9 + 544);
if (((((($l11 < -6917529027641081856)) ? (((($l11 >> 56) & 255)) & 31) : $t202) === 0))) { goto B571; }
namespace\f98(($l9 + 1440) & 0xFFFFFFFF, 1068777, 57);
F1012::run(($l9 + 1440) & 0xFFFFFFFF, ($l9 + 536) & 0xFFFFFFFF);
namespace\f98(($l9 + 1440) & 0xFFFFFFFF, 1096558, 37);
B571:
$l11 = (namespace\__loadI64($l9 + 576));
$t205 = namespace\__loadI64($l9 + 568);
if (((((($l11 < -6917529027641081856)) ? (((($l11 >> 56) & 255)) & 31) : $t205) === 0))) { goto B581; }
namespace\f98(($l9 + 1440) & 0xFFFFFFFF, 1068069, 17);
F1012::run(($l9 + 1440) & 0xFFFFFFFF, ($l9 + 560) & 0xFFFFFFFF);
namespace\f98(($l9 + 1440) & 0xFFFFFFFF, 1095908, 16);
B581:
namespace\f98(($l9 + 1440) & 0xFFFFFFFF, 1068111, 17);
F1012::run(($l9 + 1440) & 0xFFFFFFFF, ($l9 + 1392) & 0xFFFFFFFF);
if ((($l8 < 1))) { goto B593; }
namespace\f64(($l9 + 1392) & 0xFFFFFFFF);
B593:
namespace\f98(($l9 + 1440) & 0xFFFFFFFF, 1096016, 16);
namespace\f98(($l9 + 1440) & 0xFFFFFFFF, 1068143, 20);
F1012::run(($l9 + 1440) & 0xFFFFFFFF, ($l9 + 1416) & 0xFFFFFFFF);
if ((($l3 < 1))) { goto B601; }
namespace\f64(($l9 + 1416) & 0xFFFFFFFF);
B601:
namespace\f98(($l9 + 1440) & 0xFFFFFFFF, 1096651, 19);
namespace\f98(($l9 + 1440) & 0xFFFFFFFF, 1068288, 19);
F1012::run(($l9 + 1440) & 0xFFFFFFFF, ($l9 + 464) & 0xFFFFFFFF);
namespace\f98(($l9 + 1440) & 0xFFFFFFFF, 1096764, 18);
namespace\f98(($l9 + 1440) & 0xFFFFFFFF, 1068268, 19);
F1012::run(($l9 + 1440) & 0xFFFFFFFF, ($l9 + 464) & 0xFFFFFFFF);
namespace\f98(($l9 + 1440) & 0xFFFFFFFF, 1096745, 18);
$l4 = $l4 & 255;
if ((($l4 > 5))) { goto B614; }
namespace\f98(($l9 + 1440) & 0xFFFFFFFF, 1067969, 16);
F713::run(($l9 + 1440) & 0xFFFFFFFF, (($l4 < 3)) ? 2 : (((((($l7 + 4294967292) & 0xFFFFFFFF) & 255) < 3)) ? 3 : 0));
namespace\f98(($l9 + 1440) & 0xFFFFFFFF, 1095892, 15);
namespace\f98(($l9 + 1440) & 0xFFFFFFFF, 1068374, 23);
$t210 = namespace\__loadI32((($l4 << (2 & 31)) & 0xFFFFFFFF) + 1219384);
namespace\f98(($l9 + 1440) & 0xFFFFFFFF, $t210, 1);
namespace\f98(($l9 + 1440) & 0xFFFFFFFF, 1097201, 22);
goto B613;
B614:
if (((($l7 & 255) !== 7))) { goto B613; }
namespace\f98(($l9 + 1440) & 0xFFFFFFFF, 1095857, 34);
B613:
namespace\f98(($l9 + 1440) & 0xFFFFFFFF, 1096596, 21);
if (((((($l7 + 4294967292) & 0xFFFFFFFF) & 255) > 2))) { goto B632; }
$l28 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l28 !== $l27))) { goto B642; }
$l4 = 0;
goto B636;
B642:
$l2 = ($l15 + (namespace\__mul32((($l28 & 0xFFFFFFFF)), 104))) & 0xFFFFFFFF;
$l8 = (namespace\__loadI64((($l2 + 16) & 0xFFFFFFFF)));
$t215 = namespace\__loadI64((($l2 + 8) & 0xFFFFFFFF));
$l7 = (int)(($l8 < -6917529027641081856));
$l11 = ($l7) ? (((($l8 >> 56) & 255)) & 31) : $t215;
$l8 = 0;
$t216 = namespace\__loadI32($l2);
$l1 = ($l7) ? $l2 : $t216;
$l7 = $l1;
$l3 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l11 === $l8))) { goto B659; }
$l8 = (\is_int($v64 = $l8 + 1) ? $v64 : namespace\__add64($l8, 1));
$l4 = (namespace\__loadI328U($l7));
$l3 = (($l4 === 92)) ? $l8 : ((($l4 === 47)) ? $l8 : $l3);
$l7 = ($l7 + 1) & 0xFFFFFFFF;
continue 1;
}
B659:
$l8 = (\is_int($v64 = $l11 - $l3) ? $v64 : namespace\__sub64($l11, $l3));
if (((($l11 ^ \PHP_INT_MIN) < ($l8 ^ \PHP_INT_MIN)))) { goto B639; }
$l28 = (\is_int($v64 = $l28 + 1) ? $v64 : namespace\__add64($l28, 1));
namespace\f97(($l9 + 920) & 0xFFFFFFFF, $l8);
$l8 = ((($l11 ^ \PHP_INT_MIN) < ($l8 ^ \PHP_INT_MIN))) ? 0 : $l8;
$l7 = ($l1 + (($l3 & 0xFFFFFFFF))) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l8 === 0))) { goto B679; }
$l4 = (namespace\__loadI328U($l7));
namespace\f99(($l9 + 920) & 0xFFFFFFFF, ((((($l4 + 4294967231) & 0xFFFFFFFF) & 255) < 26)) ? ($l4 | 32) : $l4);
$l8 = (\is_int($v64 = $l8 + -1) ? $v64 : namespace\__add64($l8, -1));
$l7 = ($l7 + 1) & 0xFFFFFFFF;
continue 1;
}
B679:
F709::run(($l9 + 160) & 0xFFFFFFFF, ($l9 + 920) & 0xFFFFFFFF);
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
if ((!((1 ^ \PHP_INT_MIN) < ($l29 ^ \PHP_INT_MIN)))) { goto B707; }
if ((($l3 !== 19))) { goto B706; }
if (((namespace\f21(($l1) ? (($l9 + 1112) & 0xFFFFFFFF) : $l4, 1055846, 19)))) { goto B706; }
$l7 = 1;
if ((($l8 >= 1))) { goto B705; }
goto B704;
B707:
$t230 = ($l29 & 0xFFFFFFFF);
if ($t230 === 0) { goto B724; } elseif ($t230 === 1) { goto B723; } else { goto B724; }
B724:
if (((namespace\f21(($l1) ? (($l9 + 1112) & 0xFFFFFFFF) : $l4, 1055819, 12)))) { goto B706; }
$l7 = 1;
if ((($l8 >= 1))) { goto B705; }
goto B704;
B723:
$l7 = (int)(((namespace\f21(($l1) ? (($l9 + 1112) & 0xFFFFFFFF) : $l4, 1055832, 13)) === 0));
B706:
if ((($l8 < 1))) { goto B704; }
B705:
namespace\f64(($l9 + 1112) & 0xFFFFFFFF);
B704:
$t236 = namespace\__loadI32($l2 + 72);
$l8 = (namespace\__loadI64($l2 + 80));
$l1 = (($l8 === 0)) ? 1299392 : $t236;
$l4 = (F1943::run($l1, $l8, 1219360));
if (($l7)) { goto B750; }
if (((($l4 & 1) === 0))) { continue 1; }
B750:
break;
}
if (((((int)(($l11 === 0))) === 0))) { goto B758; }
namespace\__store24($l9 + 1256, 0, 12, 1055819);
goto B637;
B758:
$l3 = (namespace\__loadI64($l2 + 16));
namespace\__storeI64($l9 + 1272, $l3);
namespace\__storeI64($l9 + 1264, (namespace\__loadI64($l2 + 8)));
namespace\__storeI64($l9 + 1256, (namespace\__loadI64($l2)));
if ((($l3 > 0))) { goto B638; }
if ((($l3 === -5764607523034234880))) { goto B638; }
goto B637;
B639:
namespace\f45(375335545, 27);
namespace\__trap();
B638:
namespace\f73(($l9 + 1256) & 0xFFFFFFFF);
B637:
$l3 = 0;
F1793::run(($l9 + 144) & 0xFFFFFFFF, $l1, $l8, 1218976, 0);
$l11 = $l8;
if ((((namespace\__loadI64($l9 + 144)) !== 1))) { goto B788; }
$l3 = (namespace\__loadI64($l9 + 152));
$l11 = (\is_int($v64 = $l3 + 42) ? $v64 : namespace\__add64($l3, 42));
if (((($l11 ^ \PHP_INT_MIN) < ($l3 ^ \PHP_INT_MIN)))) { goto B451; }
F1793::run(($l9 + 128) & 0xFFFFFFFF, $l1, $l8, 1219000, $l11);
$t251 = namespace\__loadI64($l9 + 136);
$l11 = (((namespace\__loadI64($l9 + 128)) === 1)) ? $t251 : $l8;
B788:
if (((($l8 ^ \PHP_INT_MIN) < ($l11 ^ \PHP_INT_MIN)))) { goto B452; }
if (((($l11 ^ \PHP_INT_MIN) < ($l3 ^ \PHP_INT_MIN)))) { goto B452; }
$l4 = 1;
$l2 = ($l1 + (($l3 & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l3 = (\is_int($v64 = $l11 - $l3) ? $v64 : namespace\__sub64($l11, $l3));
if (((((F1943::run($l2, $l3, 1219072)) & 1) === 0))) { goto B808; }
$l8 = 9;
$l7 = 1062060;
goto B807;
B808:
if (((((F1943::run($l2, $l3, 1219120)) & 1) === 0))) { goto B818; }
$l8 = 7;
$l7 = 1061768;
goto B807;
B818:
$l8 = 8;
if (((((F1943::run($l2, $l3, 1218952)) & 1) === 0))) { goto B827; }
$l7 = 1061787;
goto B807;
B827:
if (((((F1943::run($l2, $l3, 1219048)) & 1) === 0))) { goto B834; }
$l8 = 5;
$l7 = 1062156;
goto B807;
B834:
if (((((F1943::run($l2, $l3, 1219024)) & 1) === 0))) { goto B842; }
$l7 = 1062125;
goto B807;
B842:
$l7 = 1088926;
if (((F1943::run($l2, $l3, 1219144)) & 1)) { goto B807; }
$t267 = F1943::run($l2, $l3, 1218928);
B807:
namespace\__storeI64($l9 + 1207, (namespace\__loadI64($l9 + 1272)));
namespace\__storeI64($l9 + 1199, (namespace\__loadI64($l9 + 1264)));
namespace\__storeI64($l9 + 1191, (namespace\__loadI64($l9 + 1256)));
B636:
namespace\__storeI328($l9 + 944, $l4);
namespace\__storeI64($l9 + 945, (namespace\__loadI64($l9 + 1184)));
namespace\__storeI64($l9 + 953, (namespace\__loadI64($l9 + 1192)));
namespace\__storeI64($l9 + 961, (namespace\__loadI64($l9 + 1200)));
namespace\__storeI64($l9 + 968, (namespace\__loadI64($l9 + 1207)));
namespace\__store24($l9 + 976, 0, $l8, $l7);
namespace\__copy($__bloodpdfEngineM, ($l9 + 1184) & 0xFFFFFFFF, ($l9 + 944) & 0xFFFFFFFF, 56);
F2522::run(($l9 + 1184) & 0xFFFFFFFF, ($l9 + 944) & 0xFFFFFFFF);
if ((((namespace\__loadI328U($l9 + 1184)) === 0))) { goto B632; }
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
namespace\f98(($l9 + 1440) & 0xFFFFFFFF, 1097986, 32);
namespace\f98(($l9 + 1440) & 0xFFFFFFFF, 1097769, 64);
namespace\f98(($l9 + 1440) & 0xFFFFFFFF, 1097927, 58);
namespace\f98(($l9 + 1440) & 0xFFFFFFFF, 1097555, 63);
namespace\f98(($l9 + 1440) & 0xFFFFFFFF, 1095925, 27);
namespace\f98(($l9 + 1440) & 0xFFFFFFFF, 1096714, 14);
namespace\f98(($l9 + 1440) & 0xFFFFFFFF, 1097477, 39);
namespace\f98(($l9 + 1440) & 0xFFFFFFFF, 1097238, 76);
namespace\f98(($l9 + 1440) & 0xFFFFFFFF, 1097315, 110);
namespace\f98(($l9 + 1440) & 0xFFFFFFFF, 1095808, 48);
namespace\f98(($l9 + 1440) & 0xFFFFFFFF, 1095683, 28);
namespace\f98(($l9 + 1440) & 0xFFFFFFFF, 1096033, 17);
namespace\f98(($l9 + 1440) & 0xFFFFFFFF, 1097474, 42);
namespace\f98(($l9 + 1440) & 0xFFFFFFFF, 1097079, 65);
namespace\f98(($l9 + 1440) & 0xFFFFFFFF, 1096830, 63);
namespace\f98(($l9 + 1440) & 0xFFFFFFFF, 1095742, 65);
namespace\f98(($l9 + 1440) & 0xFFFFFFFF, 1096320, 100);
namespace\f98(($l9 + 1440) & 0xFFFFFFFF, 1096695, 18);
namespace\f98(($l9 + 1440) & 0xFFFFFFFF, 1097474, 42);
namespace\f98(($l9 + 1440) & 0xFFFFFFFF, 1097017, 61);
namespace\f98(($l9 + 1440) & 0xFFFFFFFF, 1096830, 63);
namespace\f98(($l9 + 1440) & 0xFFFFFFFF, 1095742, 65);
namespace\f98(($l9 + 1440) & 0xFFFFFFFF, 1096421, 136);
namespace\f98(($l9 + 1440) & 0xFFFFFFFF, 1096695, 18);
namespace\f98(($l9 + 1440) & 0xFFFFFFFF, 1097474, 42);
namespace\f98(($l9 + 1440) & 0xFFFFFFFF, 1096894, 56);
namespace\f98(($l9 + 1440) & 0xFFFFFFFF, 1096830, 63);
namespace\f98(($l9 + 1440) & 0xFFFFFFFF, 1095742, 65);
namespace\f98(($l9 + 1440) & 0xFFFFFFFF, 1096070, 135);
namespace\f98(($l9 + 1440) & 0xFFFFFFFF, 1096695, 18);
namespace\f98(($l9 + 1440) & 0xFFFFFFFF, 1097474, 42);
namespace\f98(($l9 + 1440) & 0xFFFFFFFF, 1096951, 65);
namespace\f98(($l9 + 1440) & 0xFFFFFFFF, 1096830, 63);
namespace\f98(($l9 + 1440) & 0xFFFFFFFF, 1095742, 65);
namespace\f98(($l9 + 1440) & 0xFFFFFFFF, 1096206, 113);
namespace\f98(($l9 + 1440) & 0xFFFFFFFF, 1096695, 18);
namespace\f98(($l9 + 1440) & 0xFFFFFFFF, 1096051, 18);
namespace\f98(($l9 + 1440) & 0xFFFFFFFF, 1095712, 29);
namespace\f98(($l9 + 1440) & 0xFFFFFFFF, 1096698, 15);
namespace\f98(($l9 + 1440) & 0xFFFFFFFF, 1096729, 15);
namespace\f98(($l9 + 1440) & 0xFFFFFFFF, 1095953, 28);
namespace\f98(($l9 + 1440) & 0xFFFFFFFF, 1096596, 21);
namespace\f98(($l9 + 1440) & 0xFFFFFFFF, 1097986, 32);
namespace\f98(($l9 + 1440) & 0xFFFFFFFF, 1097687, 68);
namespace\f98(($l9 + 1440) & 0xFFFFFFFF, 1096783, 46);
namespace\f98(($l9 + 1440) & 0xFFFFFFFF, 1068308, 24);
F1012::run(($l9 + 1440) & 0xFFFFFFFF, ($l9 + 1112) & 0xFFFFFFFF);
namespace\f98(($l9 + 1440) & 0xFFFFFFFF, 1097145, 23);
namespace\f98(($l9 + 1440) & 0xFFFFFFFF, 1096618, 32);
namespace\f98(($l9 + 1440) & 0xFFFFFFFF, 1068189, 24);
F1012::run(($l9 + 1440) & 0xFFFFFFFF, ($l9 + 1256) & 0xFFFFFFFF);
namespace\f98(($l9 + 1440) & 0xFFFFFFFF, 1096671, 23);
namespace\f98(($l9 + 1440) & 0xFFFFFFFF, 1096596, 21);
if ((((namespace\__loadI64($l9 + 1272)) < 1))) { goto B955; }
namespace\f64(($l9 + 1256) & 0xFFFFFFFF);
B955:
if ((((namespace\__loadI64($l9 + 1128)) < 1))) { goto B632; }
namespace\f64(($l9 + 1112) & 0xFFFFFFFF);
B632:
$l4 = ($l0 + 280) & 0xFFFFFFFF;
namespace\f98(($l9 + 1440) & 0xFFFFFFFF, 1097426, 12);
namespace\f98(($l9 + 1440) & 0xFFFFFFFF, 1097224, 13);
namespace\f98(($l9 + 1440) & 0xFFFFFFFF, 1068408, 19);
$l3 = (namespace\__loadI64($l9 + 1456));
$l8 = (namespace\__loadI64($l9 + 1448));
$l7 = (namespace\__loadI32($l9 + 1440));
if ((((namespace\__loadI328U($l9 + 944)) !== 1))) { goto B976; }
F2523::run(($l9 + 944) & 0xFFFFFFFF);
B976:
F1035::run(($l9 + 944) & 0xFFFFFFFF, 1247744);
$l2 = (namespace\__loadI32($l9 + 944));
$l11 = (namespace\__loadI64($l9 + 952));
$l26 = (F428::run($l4, (($l11 === 0)) ? 1299392 : $l2, $l11, (($l8 === 0)) ? 1299392 : $l7, $l8, 0));
if ((((namespace\__loadI64($l9 + 960)) === 0))) { goto B989; }
namespace\f85($l2);
B989:
if ((($l3 === 0))) { goto B453; }
namespace\f85($l7);
B453:
if (((((((namespace\__loadI328U($l0 + 560)) + 4294967295) & 0xFFFFFFFF) & 255) > 5))) { goto B450; }
$l1 = (namespace\__loadI328U($l0 + 866));
F2166::run(($l9 + 1440) & 0xFFFFFFFF, 1219168);
F1790::run(($l9 + 1416) & 0xFFFFFFFF, 1246160);
F883::run(($l9 + 1392) & 0xFFFFFFFF, 62289, 65536, 71372);
F883::run(($l9 + 1368) & 0xFFFFFFFF, 28578, 14581, 912);
F883::run(($l9 + 1344) & 0xFFFFFFFF, 25241, 46981, 6362);
F883::run(($l9 + 1320) & 0xFFFFFFFF, 9376, 3972, 46799);
namespace\f97(($l9 + 944) & 0xFFFFFFFF, 16);
namespace\f98(($l9 + 944) & 0xFFFFFFFF, 1050483, 4);
F697::run(($l9 + 944) & 0xFFFFFFFF, 0);
F697::run(($l9 + 944) & 0xFFFFFFFF, 16777216);
F702::run(($l9 + 944) & 0xFFFFFFFF, 13058);
$l28 = (namespace\__loadI64($l9 + 960));
$l29 = (namespace\__loadI64($l9 + 944));
$l27 = (namespace\__loadI64($l9 + 1448));
$l30 = namespace\__add64((((\is_int($v64 = $l27 + 3) ? $v64 : namespace\__add64($l27, 3))) & 562949953421308), 240);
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
namespace\f97(($l9 + 1296) & 0xFFFFFFFF, $l8);
F692::run(($l9 + 1296) & 0xFFFFFFFF, ($l8 & 0xFFFFFFFF));
F697::run(($l9 + 1296) & 0xFFFFFFFF, 0);
F697::run(($l9 + 1296) & 0xFFFFFFFF, 4098);
namespace\f98(($l9 + 1296) & 0xFFFFFFFF, 1053483, 4);
namespace\f98(($l9 + 1296) & 0xFFFFFFFF, 1094207, 4);
namespace\f98(($l9 + 1296) & 0xFFFFFFFF, 1093804, 4);
F702::run(($l9 + 1296) & 0xFFFFFFFF, 58375);
F702::run(($l9 + 1296) & 0xFFFFFFFF, 256);
F702::run(($l9 + 1296) & 0xFFFFFFFF, 256);
F702::run(($l9 + 1296) & 0xFFFFFFFF, 0);
F702::run(($l9 + 1296) & 0xFFFFFFFF, 0);
F702::run(($l9 + 1296) & 0xFFFFFFFF, 0);
namespace\f98(($l9 + 1296) & 0xFFFFFFFF, 1054377, 4);
F697::run(($l9 + 1296) & 0xFFFFFFFF, 0);
F697::run(($l9 + 1296) & 0xFFFFFFFF, 0);
F697::run(($l9 + 1296) & 0xFFFFFFFF, 0);
F697::run(($l9 + 1296) & 0xFFFFFFFF, 0);
F697::run(($l9 + 1296) & 0xFFFFFFFF, 0);
F697::run(($l9 + 1296) & 0xFFFFFFFF, 0);
F697::run(($l9 + 1296) & 0xFFFFFFFF, 0);
F697::run(($l9 + 1296) & 0xFFFFFFFF, 3606446080);
F697::run(($l9 + 1296) & 0xFFFFFFFF, 256);
F697::run(($l9 + 1296) & 0xFFFFFFFF, 768802816);
F697::run(($l9 + 1296) & 0xFFFFFFFF, 0);
$l8 = 44;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l8 === 0))) { goto B1066; }
namespace\f99(($l9 + 1296) & 0xFFFFFFFF, 0);
$l8 = (\is_int($v64 = $l8 + -1) ? $v64 : namespace\__add64($l8, -1));
continue 1;
}
B1066:
F697::run(($l9 + 1296) & 0xFFFFFFFF, 150994944);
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
namespace\__storeI64($l9 + 1112, $l27);
$l7 = ($l9 + 1112) & 0xFFFFFFFF;
$l4 = ($l9 + 1184) & 0xFFFFFFFF;
$l2 = ($l9 + 1256) & 0xFFFFFFFF;
$l8 = 9;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l8 === 0))) { goto B1104; }
$t312 = namespace\__loadI32($l2);
F692::run(($l9 + 1296) & 0xFFFFFFFF, $t312);
$t313 = namespace\__loadI32($l4);
F692::run(($l9 + 1296) & 0xFFFFFFFF, $t313);
$t314 = namespace\__loadI32($l7);
F692::run(($l9 + 1296) & 0xFFFFFFFF, $t314);
$l8 = (\is_int($v64 = $l8 + -1) ? $v64 : namespace\__add64($l8, -1));
$l2 = ($l2 + 4) & 0xFFFFFFFF;
$l4 = ($l4 + 8) & 0xFFFFFFFF;
$l7 = ($l7 + 8) & 0xFFFFFFFF;
continue 1;
}
B1104:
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
namespace\__storeI64($l9 + 1104, $l28);
namespace\__storeI64($l9 + 1096, $l3);
namespace\__storeI64($l9 + 1088, $l29);
$l8 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l8 === 7))) { goto B1165; }
$l7 = ((($l9 + 944) & 0xFFFFFFFF) + (namespace\__mul32((($l8 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF;
$t334 = namespace\__loadI32($l7);
$l3 = (namespace\__loadI64((($l7 + 8) & 0xFFFFFFFF)));
namespace\f213(($l9 + 1296) & 0xFFFFFFFF, (($l3 === 0)) ? 1299392 : $t334, $l3);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if (((((namespace\__loadI328U($l9 + 1304)) & 3) === 0))) { goto B1164; }
namespace\f99(($l9 + 1296) & 0xFFFFFFFF, 0);
continue 1;
}
B1165:
F2524::run(($l9 + 944) & 0xFFFFFFFF);
$l3 = (namespace\__loadI64($l9 + 1312));
$l7 = (namespace\__loadI32($l9 + 1296));
$l8 = (namespace\__loadI64($l9 + 1304));
F1035::run(($l9 + 944) & 0xFFFFFFFF, 1245368);
$l4 = (namespace\__loadI32($l9 + 944));
$l11 = (namespace\__loadI64($l9 + 952));
$l25 = (F428::run(($l0 + 280) & 0xFFFFFFFF, (($l11 === 0)) ? 1299392 : $l4, $l11, (($l8 === 0)) ? 1299392 : $l7, $l8, $l1));
if ((((namespace\__loadI64($l9 + 960)) === 0))) { goto B1196; }
namespace\f85($l4);
B1196:
if ((($l3 === 0))) { goto B450; }
namespace\f85($l7);
goto B450;
B1164:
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
if (($l24)) { goto B1218; }
$l3 = (namespace\__loadI64($l0 + 496));
$l7 = (int)(($l3 === 0));
if (($l7)) { goto B1218; }
$t350 = namespace\__loadI32($l0 + 488);
$l17 = ($l7) ? 1299392 : $t350;
$l18 = ($l0 + 280) & 0xFFFFFFFF;
$l19 = (namespace\__loadI328U($l0 + 866));
$l8 = 0;
namespace\f78(($l9 + 104) & 0xFFFFFFFF, 0, 0, 0, 8, $l3, 0, 1940359667);
namespace\__storeI64($l9 + 952, 0);
namespace\__storeI32($l9 + 948, 0);
namespace\__storeI64($l9 + 960, (namespace\__loadI64($l9 + 120)));
namespace\__storeI6432($l9 + 944, (namespace\__loadI64($l9 + 104)));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l3 === $l8))) { goto B1239; }
namespace\__storeI64((namespace\f74(($l9 + 944) & 0xFFFFFFFF, 8, 1940359667)), $l8);
$l8 = (\is_int($v64 = $l8 + 1) ? $v64 : namespace\__add64($l8, 1));
continue 1;
}
B1239:
$l31 = (namespace\__loadI64($l9 + 952));
$l33 = (((1 ^ \PHP_INT_MIN) < ($l31 ^ \PHP_INT_MIN))) ? $l31 : 1;
$l16 = (namespace\__loadI32($l9 + 944));
$l30 = 1;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l30 === $l33))) { goto B1259; }
$l32 = (namespace\__loadI64((($l16 + (((($l30 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)));
$l15 = ($l17 + (namespace\__mul32((($l32 & 0xFFFFFFFF)), 104))) & 0xFFFFFFFF;
$l3 = $l30;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if (((((int)(($l3 === 0))) === 0))) { goto B1268; }
$l3 = 0;
goto B1258;
B1268:
$l8 = (namespace\__loadI64($l15 + 16));
$t362 = namespace\__loadI64($l15 + 8);
$l4 = (int)(($l8 < -6917529027641081856));
$l11 = ($l4) ? (((($l8 >> 56) & 255)) & 31) : $t362;
$l29 = (\is_int($v64 = $l3 + -1) ? $v64 : namespace\__add64($l3, -1));
$l27 = (namespace\__loadI64((($l16 + (((($l29 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)));
$l7 = ($l17 + (namespace\__mul32((($l27 & 0xFFFFFFFF)), 104))) & 0xFFFFFFFF;
$l8 = (namespace\__loadI64($l7 + 16));
$t365 = namespace\__loadI64($l7 + 8);
$l2 = (int)(($l8 < -6917529027641081856));
$l28 = ($l2) ? (((($l8 >> 56) & 255)) & 31) : $t365;
$l8 = ((($l11 ^ \PHP_INT_MIN) < ($l28 ^ \PHP_INT_MIN))) ? $l11 : $l28;
$t366 = namespace\__loadI32($l7);
$l7 = ($l2) ? $l7 : $t366;
$t367 = namespace\__loadI32($l15);
$l4 = ($l4) ? $l15 : $t367;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l8 === 0))) { goto B1294; }
$l8 = (\is_int($v64 = $l8 + -1) ? $v64 : namespace\__add64($l8, -1));
$l2 = (namespace\__loadI328U($l7));
$l1 = (namespace\__loadI328U($l4));
$l4 = ($l4 + 1) & 0xFFFFFFFF;
$l7 = ($l7 + 1) & 0xFFFFFFFF;
if ((($l1 === $l2))) { continue 1; }
break;
}
if ((($l1 >= $l2))) { goto B1258; }
goto B1293;
B1294:
if ((!(($l11 ^ \PHP_INT_MIN) < ($l28 ^ \PHP_INT_MIN)))) { goto B1258; }
B1293:
namespace\__storeI64((($l16 + (((($l3 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), $l27);
$l3 = $l29;
continue 1;
}
B1259:
$l40 = 0;
$l41 = (int)(($l31 === 0));
if (($l41)) { goto B1323; }
namespace\f78(($l9 + 80) & 0xFFFFFFFF, 0, 0, 0, 4, $l31, 0, 1940359667);
$l40 = (namespace\__loadI32($l9 + 80));
B1323:
namespace\f97(($l9 + 800) & 0xFFFFFFFF, namespace\__add64(((\is_int($v64 = $l31 * 48) ? $v64 : namespace\__mul64($l31, 48))), 64));
namespace\f98(($l9 + 800) & 0xFFFFFFFF, 1061357, 29);
$l3 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l3 === $l31))) { goto B1338; }
$l1 = ($l3 & 0xFFFFFFFF);
$t377 = namespace\__loadI32((($l16 + (($l1 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l2 = ($l17 + ((($t377 * 104) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l8 = (namespace\__loadI64((($l2 + 16) & 0xFFFFFFFF)));
$t379 = namespace\__loadI64((($l2 + 8) & 0xFFFFFFFF));
$l7 = (int)(($l8 < -6917529027641081856));
$l11 = ($l7) ? (((($l8 >> 56) & 255)) & 31) : $t379;
if (((((int)(($l11 === 0))) === 0))) { goto B1337; }
namespace\__store24($l9 + 1416, 0, 14, 1054997);
goto B1336;
B1338:
if ((((namespace\__loadI64($l9 + 960)) === 0))) { goto B1357; }
namespace\f85($l16);
B1357:
namespace\f98(($l9 + 800) & 0xFFFFFFFF, 1068602, 8);
$l32 = ((F903::run($l18, ($l9 + 800) & 0xFFFFFFFF)) << (32 & 63)) | 1;
goto B1217;
B1337:
namespace\__storeI64($l9 + 1424, $l11);
namespace\__storeI32($l9 + 1420, 0);
namespace\__storeI64($l9 + 1432, (($l8 === 0)) ? 0 : -5764607523034234880);
$t384 = namespace\__loadI32($l2);
namespace\__storeI32($l9 + 1416, ($l7) ? $l2 : $t384);
if ((($l8 === 0))) { goto B1336; }
namespace\f73(($l9 + 1416) & 0xFFFFFFFF);
B1336:
$l3 = (\is_int($v64 = $l3 + 1) ? $v64 : namespace\__add64($l3, 1));
$l8 = (namespace\__loadI64($l9 + 1432));
namespace\__storeI64($l9 + 1200, $l8);
namespace\__storeI64($l9 + 1184, (namespace\__loadI64($l9 + 1416)));
$l11 = (namespace\__loadI64($l9 + 1424));
namespace\__storeI64($l9 + 1192, $l11);
$l7 = (int)(($l8 < -6917529027641081856));
$l8 = ($l7) ? (((($l8 >> 56) & 255)) & 31) : $l11;
namespace\f97(($l9 + 1464) & 0xFFFFFFFF, $l8);
$t389 = namespace\__loadI32($l9 + 1184);
$l7 = ($l7) ? (($l9 + 1184) & 0xFFFFFFFF) : $t389;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l8 === 0))) { goto B1391; }
$l4 = (namespace\__loadI328U($l7));
namespace\f99(($l9 + 1464) & 0xFFFFFFFF, ((((($l4 + 4294967264) & 0xFFFFFFFF) & 255) < 95)) ? $l4 : 95);
$l8 = (\is_int($v64 = $l8 + -1) ? $v64 : namespace\__add64($l8, -1));
$l7 = ($l7 + 1) & 0xFFFFFFFF;
continue 1;
}
B1391:
if ((((namespace\__loadI64($l9 + 1472)) !== 0))) { goto B1405; }
$l11 = 0;
$l8 = 14;
$l7 = 1054997;
if ((((namespace\__loadI64($l9 + 1480)) === 0))) { goto B1404; }
namespace\f85((namespace\__loadI6432U($l9 + 1464)));
goto B1404;
B1405:
F709::run(($l9 + 56) & 0xFFFFFFFF, ($l9 + 1464) & 0xFFFFFFFF);
$l11 = (namespace\__loadI64($l9 + 72));
$l8 = (namespace\__loadI64($l9 + 64));
$l7 = (namespace\__loadI32($l9 + 56));
B1404:
namespace\__storeI32($l9 + 1116, 0);
namespace\__storeI32($l9 + 1112, $l7);
namespace\__storeI64($l9 + 1120, $l8);
namespace\__storeI64($l9 + 1128, $l11);
$l8 = (namespace\__loadI64((($l2 + 40) & 0xFFFFFFFF)));
$t401 = namespace\__loadI64((($l2 + 32) & 0xFFFFFFFF));
$l7 = (int)(($l8 < -6917529027641081856));
$l28 = ($l7) ? (((($l8 >> 56) & 255)) & 31) : $t401;
if (((((int)(($l28 === 0))) === 0))) { goto B1432; }
$l28 = 0;
namespace\__store24($l9 + 1392, 0, 24, 1055551);
goto B1431;
B1432:
namespace\__storeI64($l9 + 1400, $l28);
namespace\__storeI32($l9 + 1396, 0);
$l28 = (($l8 === 0)) ? 0 : -5764607523034234880;
namespace\__storeI64($l9 + 1408, $l28);
$t403 = namespace\__loadI32($l2 + 24);
namespace\__storeI32($l9 + 1392, ($l7) ? (($l2 + 24) & 0xFFFFFFFF) : $t403);
if ((($l8 === 0))) { goto B1431; }
namespace\f73(($l9 + 1392) & 0xFFFFFFFF);
$l28 = (namespace\__loadI64($l9 + 1408));
B1431:
$l8 = (namespace\__loadI64((($l2 + 64) & 0xFFFFFFFF)));
$t407 = namespace\__loadI64((($l2 + 56) & 0xFFFFFFFF));
$l7 = (int)(($l8 < -6917529027641081856));
$l29 = ($l7) ? (((($l8 >> 56) & 255)) & 31) : $t407;
if ((($l29 !== 0))) { goto B1461; }
namespace\__storeI32($l9 + 1372, 0);
$l8 = (namespace\__loadI64($l9 + 1200));
$l7 = (int)(($l8 === 0));
namespace\__storeI64($l9 + 1384, ($l7) ? 0 : -5764607523034234880);
$t410 = namespace\__loadI32($l9 + 1184);
$l4 = (int)(($l8 < -6917529027641081856));
namespace\__storeI32($l9 + 1368, ($l4) ? (($l9 + 1184) & 0xFFFFFFFF) : $t410);
$t411 = namespace\__loadI64($l9 + 1192);
namespace\__storeI64($l9 + 1376, ($l4) ? (((($l8 >> 56) & 255)) & 31) : $t411);
if ((($l7 === 0))) { goto B1460; }
goto B1459;
B1461:
namespace\__storeI64($l9 + 1376, $l29);
namespace\__storeI32($l9 + 1372, 0);
$l4 = (int)(($l8 === 0));
namespace\__storeI64($l9 + 1384, ($l4) ? 0 : -5764607523034234880);
$t413 = namespace\__loadI32($l2 + 48);
namespace\__storeI32($l9 + 1368, ($l7) ? (($l2 + 48) & 0xFFFFFFFF) : $t413);
if (($l4)) { goto B1459; }
B1460:
namespace\f73(($l9 + 1368) & 0xFFFFFFFF);
B1459:
namespace\__storeI64($l9 + 1272, (namespace\__loadI64($l9 + 1384)));
namespace\__storeI64($l9 + 1264, (namespace\__loadI64($l9 + 1376)));
namespace\__storeI64($l9 + 1256, (namespace\__loadI64($l9 + 1368)));
$t418 = namespace\__loadI32($l2 + 72);
$l8 = (namespace\__loadI64($l2 + 80));
$l7 = (($l8 === 0)) ? 1299392 : $t418;
F1728::run(($l9 + 40) & 0xFFFFFFFF, $l7, $l8);
namespace\__storeI64($l9 + 1352, (namespace\__loadI64($l9 + 48)));
namespace\__storeI64($l9 + 1344, (namespace\__loadI64($l9 + 40)));
namespace\f97(($l9 + 1440) & 0xFFFFFFFF, 192);
namespace\f98(($l9 + 1440) & 0xFFFFFFFF, 1093254, 29);
F1791::run(($l9 + 1440) & 0xFFFFFFFF, ($l9 + 1392) & 0xFFFFFFFF);
if ((($l28 < 1))) { goto B1512; }
namespace\f64(($l9 + 1392) & 0xFFFFFFFF);
B1512:
namespace\f98(($l9 + 1440) & 0xFFFFFFFF, 1093181, 18);
F713::run(($l9 + 1440) & 0xFFFFFFFF, $l8);
namespace\f98(($l9 + 1440) & 0xFFFFFFFF, 1093227, 15);
F1775::run(($l9 + 1440) & 0xFFFFFFFF, ($l9 + 440) & 0xFFFFFFFF);
namespace\f98(($l9 + 1440) & 0xFFFFFFFF, 1093243, 10);
F1775::run(($l9 + 1440) & 0xFFFFFFFF, ($l9 + 440) & 0xFFFFFFFF);
namespace\f98(($l9 + 1440) & 0xFFFFFFFF, 1069056, 12);
F2424::run(($l9 + 1440) & 0xFFFFFFFF, ($l9 + 1344) & 0xFFFFFFFF);
namespace\f98(($l9 + 1440) & 0xFFFFFFFF, 1068617, 4);
$l4 = (namespace\__loadI32($l9 + 1440));
$l28 = (namespace\__loadI64($l9 + 1448));
$l7 = (F428::run($l18, (($l28 === 0)) ? 1299392 : $l4, $l28, $l7, $l8, $l19));
if ((((namespace\__loadI64($l9 + 1456)) === 0))) { goto B1532; }
namespace\f85($l4);
B1532:
namespace\f97(($l9 + 776) & 0xFFFFFFFF, 256);
namespace\f98(($l9 + 776) & 0xFFFFFFFF, 1094117, 22);
F1775::run(($l9 + 776) & 0xFFFFFFFF, ($l9 + 1112) & 0xFFFFFFFF);
if ((($l11 < 1))) { goto B1541; }
namespace\f64(($l9 + 1112) & 0xFFFFFFFF);
B1541:
namespace\f98(($l9 + 776) & 0xFFFFFFFF, 1094111, 5);
F1774::run(($l9 + 776) & 0xFFFFFFFF, ($l9 + 1184) & 0xFFFFFFFF);
namespace\f98(($l9 + 776) & 0xFFFFFFFF, 1093756, 7);
F1773::run(($l9 + 776) & 0xFFFFFFFF, ($l9 + 1256) & 0xFFFFFFFF);
if ((((namespace\__loadI64($l9 + 1272)) < 1))) { goto B1550; }
namespace\f64(($l9 + 1256) & 0xFFFFFFFF);
B1550:
namespace\f98(($l9 + 776) & 0xFFFFFFFF, 1089172, 18);
$l4 = (namespace\__loadI328U($l2 + 96));
$t432 = namespace\__loadI32((($l4 << (2 & 31)) & 0xFFFFFFFF) + 1229112);
$t433 = namespace\__loadI64((($l4 << (3 & 31)) & 0xFFFFFFFF) + 1229072);
namespace\f98(($l9 + 776) & 0xFFFFFFFF, $t432, $t433);
namespace\f98(($l9 + 776) & 0xFFFFFFFF, 1094140, 11);
$l8 = $l7;
F713::run(($l9 + 776) & 0xFFFFFFFF, $l8);
namespace\f98(($l9 + 776) & 0xFFFFFFFF, 1094107, 9);
F713::run(($l9 + 776) & 0xFFFFFFFF, $l8);
namespace\f98(($l9 + 776) & 0xFFFFFFFF, 1068611, 10);
$l7 = (F903::run($l18, ($l9 + 776) & 0xFFFFFFFF));
namespace\__storeI32((($l40 + (($l1 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), $l7);
namespace\f99(($l9 + 800) & 0xFFFFFFFF, 32);
F1773::run(($l9 + 800) & 0xFFFFFFFF, ($l9 + 1184) & 0xFFFFFFFF);
if ((((namespace\__loadI64($l9 + 1200)) < 1))) { goto B1573; }
namespace\f64(($l9 + 1184) & 0xFFFFFFFF);
B1573:
namespace\f99(($l9 + 800) & 0xFFFFFFFF, 32);
F713::run(($l9 + 800) & 0xFFFFFFFF, $l7);
namespace\f98(($l9 + 800) & 0xFFFFFFFF, 1061722, 4);
continue 1;
}
B1258:
namespace\__storeI64((($l16 + (((($l3 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), $l32);
$l30 = (\is_int($v64 = $l30 + 1) ? $v64 : namespace\__add64($l30, 1));
continue 1;
}
B1218:
$l41 = 1;
$l31 = 0;
$l40 = 0;
$l32 = 0;
B1217:
if (($l10 & 255)) { goto B1595; }
$l14 = 0;
$l12 = 1098060;
if ((($l13 < 1))) { goto B1600; }
namespace\f64(($l9 + 440) & 0xFFFFFFFF);
B1600:
$l13 = 0;
B1595:
namespace\__store24($l9 + 416, $l13, $l14, $l12);
$l7 = (namespace\__loadI32($l0 + 848));
namespace\__storeI64($l9 + 944, 0);
namespace\__storeI64($l9 + 952, 0);
namespace\__storeI64($l9 + 960, 0);
namespace\f98(($l9 + 944) & 0xFFFFFFFF, 1069053, 2);
F2359::run(($l9 + 944) & 0xFFFFFFFF, 1245344, ($l9 + 488) & 0xFFFFFFFF);
$l42 = ($l9 + 512) & 0xFFFFFFFF;
F2359::run(($l9 + 944) & 0xFFFFFFFF, 1246808, $l42);
$l43 = ($l9 + 536) & 0xFFFFFFFF;
F2359::run(($l9 + 944) & 0xFFFFFFFF, 1245176, $l43);
F2359::run(($l9 + 944) & 0xFFFFFFFF, 1245320, ($l9 + 560) & 0xFFFFFFFF);
$l8 = (namespace\__loadI64($l9 + 600));
$t441 = namespace\__loadI64($l9 + 592);
$l4 = (int)(($l8 < -6917529027641081856));
$l3 = ($l4) ? (((($l8 >> 56) & 255)) & 31) : $t441;
if ((($l3 === 0))) { goto B1624; }
namespace\__storeI64($l9 + 1264, $l3);
namespace\__storeI32($l9 + 1260, 0);
$l2 = (int)(($l8 === 0));
namespace\__storeI64($l9 + 1272, ($l2) ? 0 : -5764607523034234880);
$t443 = namespace\__loadI32($l9 + 584);
namespace\__storeI32($l9 + 1256, ($l4) ? (($l9 + 584) & 0xFFFFFFFF) : $t443);
if (($l2)) { goto B1623; }
namespace\f73(($l9 + 1256) & 0xFFFFFFFF);
goto B1623;
B1624:
namespace\__store24($l9 + 1256, 0, 14, 1088935);
B1623:
namespace\__storeI64($l9 + 1200, (namespace\__loadI64($l9 + 1272)));
namespace\__storeI64($l9 + 1192, (namespace\__loadI64($l9 + 1264)));
namespace\__storeI64($l9 + 1184, (namespace\__loadI64($l9 + 1256)));
$l8 = (namespace\__loadI64($l9 + 624));
$t449 = namespace\__loadI64($l9 + 616);
$l4 = (int)(($l8 < -6917529027641081856));
$l3 = ($l4) ? (((($l8 >> 56) & 255)) & 31) : $t449;
if ((($l3 === 0))) { goto B1655; }
namespace\__storeI64($l9 + 1448, $l3);
namespace\__storeI32($l9 + 1444, 0);
$l2 = (int)(($l8 === 0));
namespace\__storeI64($l9 + 1456, ($l2) ? 0 : -5764607523034234880);
$t451 = namespace\__loadI32($l9 + 608);
namespace\__storeI32($l9 + 1440, ($l4) ? (($l9 + 608) & 0xFFFFFFFF) : $t451);
if (($l2)) { goto B1654; }
namespace\f73(($l9 + 1440) & 0xFFFFFFFF);
goto B1654;
B1655:
namespace\__store24($l9 + 1440, 0, 27, 1089881);
B1654:
namespace\__storeI64($l9 + 1128, (namespace\__loadI64($l9 + 1456)));
namespace\__storeI64($l9 + 1120, (namespace\__loadI64($l9 + 1448)));
namespace\__storeI64($l9 + 1112, (namespace\__loadI64($l9 + 1440)));
namespace\f98(($l9 + 944) & 0xFFFFFFFF, 1092713, 10);
F1773::run(($l9 + 944) & 0xFFFFFFFF, ($l9 + 1184) & 0xFFFFFFFF);
if ((((namespace\__loadI64($l9 + 1200)) < 1))) { goto B1687; }
namespace\f64(($l9 + 1184) & 0xFFFFFFFF);
B1687:
namespace\f98(($l9 + 944) & 0xFFFFFFFF, 1092810, 11);
F1773::run(($l9 + 944) & 0xFFFFFFFF, ($l9 + 1112) & 0xFFFFFFFF);
if ((((namespace\__loadI64($l9 + 1128)) < 1))) { goto B1695; }
namespace\f64(($l9 + 1112) & 0xFFFFFFFF);
B1695:
if (((((($l13 < -6917529027641081856)) ? (((($l13 >> 56) & 255)) & 31) : $l14) === 0))) { goto B1701; }
namespace\f98(($l9 + 944) & 0xFFFFFFFF, 1093227, 15);
F1775::run(($l9 + 944) & 0xFFFFFFFF, ($l9 + 416) & 0xFFFFFFFF);
namespace\f98(($l9 + 944) & 0xFFFFFFFF, 1093243, 10);
F1775::run(($l9 + 944) & 0xFFFFFFFF, ($l9 + 416) & 0xFFFFFFFF);
B1701:
namespace\f98(($l9 + 944) & 0xFFFFFFFF, 1068703, 3);
namespace\__storeI64($l9 + 320, (namespace\__loadI64($l9 + 960)));
namespace\__storeI64($l9 + 312, (namespace\__loadI64($l9 + 952)));
namespace\__storeI64($l9 + 304, (namespace\__loadI64($l9 + 944)));
if ((($l13 < 1))) { goto B1716; }
namespace\f64(($l9 + 416) & 0xFFFFFFFF);
B1716:
$l12 = ($l0 + 280) & 0xFFFFFFFF;
F434::run($l12, $l7, ($l9 + 304) & 0xFFFFFFFF);
$l7 = (namespace\__loadI32($l0 + 844));
$l4 = (namespace\__loadI32($l0 + 736));
$l8 = (namespace\__loadI64($l0 + 744));
namespace\f97(($l9 + 944) & 0xFFFFFFFF, namespace\__add64(((\is_int($v64 = $l8 * 10) ? $v64 : namespace\__mul64($l8, 10))), 64));
F432::run(($l9 + 944) & 0xFFFFFFFF, 1247576, (($l8 === 0)) ? 1299392 : $l4, $l8);
F433::run(($l9 + 944) & 0xFFFFFFFF, 1247528, $l8);
namespace\f98(($l9 + 944) & 0xFFFFFFFF, 1068703, 3);
namespace\__storeI64($l9 + 296, (namespace\__loadI64($l9 + 960)));
namespace\__storeI64($l9 + 288, (namespace\__loadI64($l9 + 952)));
namespace\__storeI64($l9 + 280, (namespace\__loadI64($l9 + 944)));
F434::run($l12, $l7, ($l9 + 280) & 0xFFFFFFFF);
$l30 = 0;
if ((($l6 === 0))) { goto B1741; }
$l28 = (namespace\__loadI64($l0 + 744));
if ((($l28 === 0))) { goto B1741; }
$l20 = (namespace\__loadI32($l0 + 760));
$l29 = (namespace\__loadI64($l0 + 768));
$l21 = (namespace\__loadI32($l0 + 736));
$l1 = ($l9 + 968) & 0xFFFFFFFF;
$l19 = (F100::run($l12));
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
if ((($l11 !== $l6))) { goto B1784; }
if ((((namespace\__loadI64($l9 + 1456)) === 0))) { goto B1787; }
namespace\f85((namespace\__loadI6432U($l9 + 1440)));
B1787:
if ((((namespace\__loadI64($l9 + 1272)) === 0))) { goto B1794; }
namespace\f85((namespace\__loadI6432U($l9 + 1256)));
B1794:
$l4 = (namespace\__loadI32($l9 + 1184));
$l8 = (namespace\__loadI64($l9 + 1192));
$l2 = 0;
$l3 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l8 === $l3))) { goto B1783; }
$l1 = $l19;
$l7 = ($l4 + $l2) & 0xFFFFFFFF;
$l15 = (namespace\__loadI32((($l7 + 64) & 0xFFFFFFFF)));
if (((($l15 >= 0x80000000 ? $l15 - 0x100000000 : $l15) < namespace\__s32(0)))) { goto B1812; }
if ((!(($l15 ^ \PHP_INT_MIN) < ($l8 ^ \PHP_INT_MIN)))) { goto B1781; }
$l1 = (namespace\__loadI32((((($l4 + ((($l15 * 80) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 56) & 0xFFFFFFFF)));
B1812:
namespace\__zero24($l9 + 848);
namespace\f98(($l9 + 848) & 0xFFFFFFFF, 1093337, 10);
F1773::run(($l9 + 848) & 0xFFFFFFFF, $l7);
F429::run(($l9 + 848) & 0xFFFFFFFF, 1246568, $l1);
$l1 = (namespace\__loadI32((($l7 + 68) & 0xFFFFFFFF)));
if ((($l1 === 0))) { goto B1829; }
F429::run(($l9 + 848) & 0xFFFFFFFF, 1245608, $l1);
B1829:
$l1 = (namespace\__loadI32((($l7 + 72) & 0xFFFFFFFF)));
if ((($l1 === 0))) { goto B1836; }
F429::run(($l9 + 848) & 0xFFFFFFFF, 1247432, $l1);
B1836:
$l11 = (namespace\__loadI64((($l7 + 32) & 0xFFFFFFFF)));
if ((($l11 === 0))) { goto B1843; }
$l1 = (namespace\__loadI32((($l7 + 24) & 0xFFFFFFFF)));
$l15 = (namespace\__loadI32($l1));
if ((!(($l15 ^ \PHP_INT_MIN) < ($l8 ^ \PHP_INT_MIN)))) { goto B1780; }
$l1 = (namespace\__loadI32((((($l1 + (((($l11 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF) + 4294967292) & 0xFFFFFFFF)));
if ((!(($l1 ^ \PHP_INT_MIN) < ($l8 ^ \PHP_INT_MIN)))) { goto B1779; }
$l1 = (namespace\__loadI32((((($l4 + ((($l1 * 80) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 56) & 0xFFFFFFFF)));
$l15 = (namespace\__loadI32((((($l4 + ((($l15 * 80) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 56) & 0xFFFFFFFF)));
$l11 = (F2033::run($l4, $l8, $l3));
F429::run(($l9 + 848) & 0xFFFFFFFF, 1246424, $l15);
F429::run(($l9 + 848) & 0xFFFFFFFF, 1245872, $l1);
namespace\f98(($l9 + 848) & 0xFFFFFFFF, 1092091, 8);
if ((((namespace\__loadI328U((($l7 + 76) & 0xFFFFFFFF))) !== 1))) { goto B1867; }
namespace\f98(($l9 + 848) & 0xFFFFFFFF, 1089317, 1);
B1867:
F713::run(($l9 + 848) & 0xFFFFFFFF, $l11);
B1843:
$t508 = namespace\__loadI32((($l7 + 60) & 0xFFFFFFFF));
F429::run(($l9 + 848) & 0xFFFFFFFF, 1246256, $t508);
namespace\f98(($l9 + 848) & 0xFFFFFFFF, 1092920, 11);
$t509 = namespace\__loadF64((($l7 + 48) & 0xFFFFFFFF));
F716::run(($l9 + 848) & 0xFFFFFFFF, $t509);
namespace\f98(($l9 + 848) & 0xFFFFFFFF, 1068503, 9);
$t510 = namespace\__loadI32((($l7 + 56) & 0xFFFFFFFF));
F434::run($l12, $t510, ($l9 + 848) & 0xFFFFFFFF);
$l3 = (\is_int($v64 = $l3 + 1) ? $v64 : namespace\__add64($l3, 1));
$l2 = ($l2 + 80) & 0xFFFFFFFF;
continue 1;
}
B1784:
$l2 = ($l5 + (namespace\__mul32((($l11 & 0xFFFFFFFF)), 40))) & 0xFFFFFFFF;
$l8 = (namespace\__loadI6432U($l2 + 32));
$l8 = ((($l8 ^ \PHP_INT_MIN) < ($l28 ^ \PHP_INT_MIN))) ? $l8 : 0;
if ((!(($l8 ^ \PHP_INT_MIN) < ($l29 ^ \PHP_INT_MIN)))) { goto B1782; }
$l15 = ($l8 & 0xFFFFFFFF);
$l17 = (namespace\__loadI32((($l21 + (($l15 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)));
$l11 = (\is_int($v64 = $l11 + 1) ? $v64 : namespace\__add64($l11, 1));
$l7 = (namespace\__loadI328U($l2 + 37));
$l4 = (($l7 > 1)) ? $l7 : 1;
$t515 = namespace\__loadI32($l9 + 1440);
$l3 = (namespace\__loadI64($l9 + 1448));
$l7 = ((($t515 + (($l3 & 0xFFFFFFFF))) & 0xFFFFFFFF) + 4294967295) & 0xFFFFFFFF;
$t517 = namespace\__loadF64((($l20 + (($l15 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$t518 = namespace\__loadF64($l2 + 24);
$l44 = $t517 - $t518;
$l8 = (namespace\__loadI64($l9 + 1264));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if (((((int)(($l3 === 0))) === 0))) { goto B1912; }
$l3 = 0;
goto B1772;
B1912:
if ((((namespace\__loadI328U($l7)) < $l4))) { goto B1772; }
$l7 = ($l7 + 4294967295) & 0xFFFFFFFF;
$l3 = (\is_int($v64 = $l3 + -1) ? $v64 : namespace\__add64($l3, -1));
$l8 = namespace\__sub64($l8, (((int)(($l8 !== 0)))));
continue 1;
}
B1783:
$l11 = 0;
$l29 = (namespace\__loadI64($l9 + 1120));
$l3 = $l29;
$l1 = (namespace\__loadI32($l9 + 1112));
$l7 = $l1;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l3 === 0))) { goto B1934; }
$l2 = (namespace\__loadI32($l7));
$l28 = $l2;
if ((!(($l28 ^ \PHP_INT_MIN) < ($l8 ^ \PHP_INT_MIN)))) { goto B1778; }
if ((((namespace\__loadI328U((((($l4 + ((($l2 * 80) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 76) & 0xFFFFFFFF))) === 0))) { goto B1945; }
$l2 = 0;
$l28 = 1;
goto B1944;
B1945:
$t530 = F2033::run($l4, $l8, $l28);
$l28 = (\is_int($v64 = $t530 + 1) ? $v64 : namespace\__add64($t530, 1));
$l2 = (int)(($l28 === 0));
B1944:
if (($l2 & 1)) { goto B1777; }
$l28 = (\is_int($v64 = $l11 + $l28) ? $v64 : namespace\__add64($l11, $l28));
if (((($l28 ^ \PHP_INT_MIN) < ($l11 ^ \PHP_INT_MIN)))) { goto B1776; }
$l3 = (\is_int($v64 = $l3 + -1) ? $v64 : namespace\__add64($l3, -1));
$l7 = ($l7 + 4) & 0xFFFFFFFF;
$l11 = $l28;
continue 1;
}
B1934:
namespace\__zero24($l9 + 824);
if ((($l29 === 0))) { goto B1775; }
$l7 = (namespace\__loadI32($l1));
if ((!(($l7 ^ \PHP_INT_MIN) < ($l8 ^ \PHP_INT_MIN)))) { goto B1774; }
$t536 = namespace\__loadI32((((($l4 + ((($l7 * 80) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 56) & 0xFFFFFFFF));
F429::run(($l9 + 824) & 0xFFFFFFFF, 1247192, $t536);
$l7 = (namespace\__loadI32((((($l1 + (((($l29 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF) + 4294967292) & 0xFFFFFFFF)));
if ((((namespace\__loadI64($l9 + 1128)) === 0))) { goto B1981; }
namespace\f85($l1);
B1981:
if ((!(($l7 ^ \PHP_INT_MIN) < ($l8 ^ \PHP_INT_MIN)))) { goto B1773; }
$l7 = (namespace\__loadI32((((($l4 + ((($l7 * 80) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 56) & 0xFFFFFFFF)));
$t542 = namespace\__loadI64($l9 + 1200);
F2525::run($l4, $l8, $t542);
F429::run(($l9 + 824) & 0xFFFFFFFF, 1245872, $l7);
F433::run(($l9 + 824) & 0xFFFFFFFF, 1247528, $l11);
namespace\f98(($l9 + 824) & 0xFFFFFFFF, 1068703, 3);
F434::run($l12, $l19, ($l9 + 824) & 0xFFFFFFFF);
$l30 = ($l19 << (32 & 63)) | 1;
goto B1741;
B1782:
namespace\f48(960905934, 48);
namespace\__trap();
B1781:
namespace\f48(960905934, 229);
namespace\__trap();
B1780:
namespace\f48(960905934, 277);
namespace\__trap();
B1779:
namespace\f48(960905934, 286);
namespace\__trap();
B1778:
namespace\f48(960905934, 366);
namespace\__trap();
B1777:
namespace\f45(960905934, 363);
namespace\__trap();
B1776:
namespace\f45(960905934, 361);
namespace\__trap();
B1775:
namespace\f48(960905934, 385);
namespace\__trap();
B1774:
namespace\f48(960905934, 381);
namespace\__trap();
B1773:
namespace\f48(960905934, 391);
namespace\__trap();
B1772:
namespace\__storeI64($l9 + 1448, $l3);
$l3 = (namespace\__loadI64($l9 + 1192));
$l7 = ($l3 & 0xFFFFFFFF);
namespace\__storeI64($l9 + 1264, $l8);
$l16 = (F100::run($l12));
if (((((int)(($l8 === 0))) === 0))) { goto B2040; }
$l15 = 4294967295;
goto B2039;
B2040:
$l15 = (namespace\__loadI32((((((namespace\__loadI32($l9 + 1256)) + (((($l8 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF) + 4294967292) & 0xFFFFFFFF)));
if (((($l15 >= 0x80000000 ? $l15 - 0x100000000 : $l15) < namespace\__s32(0)))) { goto B2039; }
if ((!(($l15 ^ \PHP_INT_MIN) < ($l3 ^ \PHP_INT_MIN)))) { goto B2054; }
$l18 = (namespace\__loadI32($l9 + 1184));
$l22 = ($l18 + ((($l15 * 80) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l8 = (namespace\__loadI64((($l22 + 32) & 0xFFFFFFFF)));
if (((((int)(($l8 === 0))) === 0))) { goto B2053; }
$l18 = 0;
goto B2052;
B2054:
namespace\f48(960905934, 154);
namespace\__trap();
B2053:
$l23 = (namespace\__loadI32((((((namespace\__loadI32((($l22 + 24) & 0xFFFFFFFF))) + (((($l8 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF) + 4294967292) & 0xFFFFFFFF)));
if ((!(($l23 ^ \PHP_INT_MIN) < ($l3 ^ \PHP_INT_MIN)))) { goto B2051; }
$l18 = ($l18 + ((($l23 * 80) & 0xFFFFFFFF))) & 0xFFFFFFFF;
namespace\__storeI32($l18 + 72, $l16);
$l18 = (namespace\__loadI32($l18 + 56));
B2052:
F925::run(($l22 + 24) & 0xFFFFFFFF, $l7);
goto B2038;
B2051:
namespace\f48(960905934, 176);
namespace\__trap();
B2039:
$l8 = (namespace\__loadI64($l9 + 1120));
if (((((int)(($l8 === 0))) === 0))) { goto B2087; }
$l18 = 0;
goto B2086;
B2087:
$l18 = (namespace\__loadI32((((((namespace\__loadI32($l9 + 1112)) + (((($l8 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF) + 4294967292) & 0xFFFFFFFF)));
if ((!(($l18 ^ \PHP_INT_MIN) < ($l3 ^ \PHP_INT_MIN)))) { goto B2037; }
$l18 = ((namespace\__loadI32($l9 + 1184)) + ((($l18 * 80) & 0xFFFFFFFF))) & 0xFFFFFFFF;
namespace\__storeI32($l18 + 72, $l16);
$l18 = (namespace\__loadI32($l18 + 56));
B2086:
namespace\__storeI32((namespace\f74(($l9 + 1112) & 0xFFFFFFFF, 4, 1921811869)), $l7);
B2038:
namespace\__zero24($l1);
namespace\__storeI64($l9 + 944, (namespace\__loadI64($l2)));
namespace\__storeI64($l9 + 952, (namespace\__loadI64($l2 + 8)));
$l8 = (namespace\__loadI64($l2 + 16));
namespace\__storeI64($l9 + 960, $l8);
if ((($l8 > 0))) { goto B2120; }
if ((($l8 !== -5764607523034234880))) { goto B2119; }
B2120:
namespace\f73(($l9 + 944) & 0xFFFFFFFF);
B2119:
namespace\__storeI32($l9 + 1004, $l17);
namespace\__storeI32($l9 + 1000, $l16);
namespace\__storeI32($l9 + 1008, $l15);
namespace\__storeF64($l9 + 992, $l44);
namespace\__storeI32($l9 + 1016, 0);
namespace\__storeI32($l9 + 1012, $l18);
namespace\__storeI328($l9 + 1020, (namespace\__loadI328U($l2 + 36)));
$t571 = namespace\f74(($l9 + 1184) & 0xFFFFFFFF, 80, 1921811869);
namespace\__copy($__bloodpdfEngineM, $t571, ($l9 + 944) & 0xFFFFFFFF, 80);
namespace\__storeI32((namespace\f74(($l9 + 1256) & 0xFFFFFFFF, 4, 1921811869)), $l7);
namespace\__storeI328((namespace\f74(($l9 + 1440) & 0xFFFFFFFF, 1, 1921811869)), $l4);
continue 1;
B2037:
break;
}
namespace\f48(960905934, 134);
namespace\__trap();
B1741:
$l21 = 0;
$l27 = (namespace\__loadI64($l0 + 576));
if (((($l27 ^ \PHP_INT_MIN) < (2 ^ \PHP_INT_MIN)))) { goto B2150; }
$l14 = (namespace\f272($l27, 4, 1989836307));
namespace\__zero24($l9 + 1112);
$l7 = ($l9 + 1256) & 0xFFFFFFFF;
$l8 = $l27;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
namespace\__zero24($l7);
if ((($l8 === 0))) { goto B2162; }
$l7 = (namespace\f74(($l9 + 1112) & 0xFFFFFFFF, 24, 1989836307));
namespace\__zero24($l7);
$l8 = (\is_int($v64 = $l8 + -1) ? $v64 : namespace\__add64($l8, -1));
$l7 = (namespace\f74(($l9 + 1256) & 0xFFFFFFFF, 24, 1989836307));
continue 1;
}
B2162:
$l13 = (namespace\__loadI64($l0 + 368));
$l15 = ($l14 & 0xFFFFFFFF);
$l11 = 0;
$l1 = (namespace\__loadI32($l9 + 1256));
$l29 = (namespace\__loadI64($l9 + 1264));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l11 === $l13))) { goto B2193; }
$t584 = namespace\__loadI64($l0 + 368);
if ((!(($l11 ^ \PHP_INT_MIN) < ($t584 ^ \PHP_INT_MIN)))) { goto B2189; }
$l6 = (\is_int($v64 = $l11 + 1) ? $v64 : namespace\__add64($l11, 1));
$t586 = namespace\__loadI32($l0 + 360);
$l2 = namespace\__mul32((($l11 & 0xFFFFFFFF)), 40);
$l28 = (namespace\__loadI64((((($t586 + $l2) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF)));
$l8 = 0;
$l7 = 0;
$l3 = $l11;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l28 !== $l8))) { goto B2211; }
$l11 = $l6;
continue 2;
B2211:
$t589 = namespace\__loadI64($l0 + 368);
if ((!(($l11 ^ \PHP_INT_MIN) < ($t589 ^ \PHP_INT_MIN)))) { goto B2190; }
$l4 = ((namespace\__loadI32($l0 + 360)) + $l2) & 0xFFFFFFFF;
$t592 = namespace\__loadI64($l4 + 8);
if ((!(($l8 ^ \PHP_INT_MIN) < ($t592 ^ \PHP_INT_MIN)))) { goto B2191; }
$l4 = (namespace\__loadI32((((namespace\__loadI32($l4)) + $l7) & 0xFFFFFFFF)));
if ((!(($l4 ^ \PHP_INT_MIN) < ($l29 ^ \PHP_INT_MIN)))) { goto B2192; }
namespace\__storeI64((namespace\f74(($l1 + ((($l4 * 24) & 0xFFFFFFFF))) & 0xFFFFFFFF, 8, 2263002861)), $l3);
$l8 = (\is_int($v64 = $l8 + 1) ? $v64 : namespace\__add64($l8, 1));
$l7 = ($l7 + 4) & 0xFFFFFFFF;
$l3 = (\is_int($v64 = $l3 + 4294967296) ? $v64 : namespace\__add64($l3, 4294967296));
continue 1;
}
break;
}
B2193:
$l21 = (F100::run($l12));
namespace\__storeI32($l15, $l21);
$l8 = (\is_int($v64 = $l27 + -1) ? $v64 : namespace\__add64($l27, -1));
$l4 = ($l27 & 0xFFFFFFFF);
$l7 = (((($l4 * 112) & 0xFFFFFFFF)) + 4294967184) & 0xFFFFFFFF;
$l16 = (((((($l4 * 24) & 0xFFFFFFFF)) + $l1) & 0xFFFFFFFF) + 4294967280) & 0xFFFFFFFF;
$l4 = ((((($l4 << (2 & 31)) & 0xFFFFFFFF) + $l15) & 0xFFFFFFFF) + 4294967292) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l11 = (\is_int($v64 = $l8 + 1) ? $v64 : namespace\__add64($l8, 1));
if ((((1 ^ \PHP_INT_MIN) < ($l11 ^ \PHP_INT_MIN)))) { goto B2258; }
$l7 = ($l15 + 4) & 0xFFFFFFFF;
$l5 = (namespace\__loadI32($l9 + 1112));
$l13 = (namespace\__loadI64($l9 + 1120));
$l4 = 112;
$l8 = 1;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l27 === $l8))) { goto B2255; }
$t603 = namespace\__loadI64($l0 + 576);
if ((!(($l8 ^ \PHP_INT_MIN) < ($t603 ^ \PHP_INT_MIN)))) { goto B2252; }
$l2 = ((namespace\__loadI32($l0 + 568)) + $l4) & 0xFFFFFFFF;
$l16 = (namespace\__loadI32($l7));
if (($l16)) { goto B2279; }
$l3 = (namespace\__loadI64((($l2 + 16) & 0xFFFFFFFF)));
$t609 = namespace\__loadI64((($l2 + 8) & 0xFFFFFFFF));
$l16 = (int)(($l3 < -6917529027641081856));
if ((((($l16) ? (((($l3 >> 56) & 255)) & 31) : $t609) !== 2))) { goto B2278; }
$t611 = namespace\__loadI32($l2);
if ((((namespace\__loadI3216U((($l16) ? $l2 : $t611))) !== 17492))) { goto B2278; }
$l16 = (namespace\__loadI32((($l2 + 96) & 0xFFFFFFFF)));
if ((!(($l16 ^ \PHP_INT_MIN) < ($l27 ^ \PHP_INT_MIN)))) { goto B2253; }
if ((((namespace\__loadI32((($l15 + (($l16 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF))) === 0))) { goto B2278; }
$l16 = (F100::run($l12));
namespace\__storeI32($l7, $l16);
B2279:
$l2 = (namespace\__loadI32((($l2 + 96) & 0xFFFFFFFF)));
if ((!(($l2 ^ \PHP_INT_MIN) < ($l13 ^ \PHP_INT_MIN)))) { goto B2254; }
F925::run(($l5 + ((($l2 * 24) & 0xFFFFFFFF))) & 0xFFFFFFFF, $l16);
B2278:
$l8 = (\is_int($v64 = $l8 + 1) ? $v64 : namespace\__add64($l8, 1));
$l4 = ($l4 + 112) & 0xFFFFFFFF;
$l7 = ($l7 + 4) & 0xFFFFFFFF;
continue 1;
}
B2258:
$t621 = namespace\__loadI64($l0 + 576);
if ((!(($l8 ^ \PHP_INT_MIN) < ($t621 ^ \PHP_INT_MIN)))) { goto B2248; }
$l17 = 0;
$l2 = ((namespace\__loadI32($l0 + 568)) + $l7) & 0xFFFFFFFF;
$l3 = (namespace\__loadI64((($l2 + 16) & 0xFFFFFFFF)));
$t625 = namespace\__loadI64((($l2 + 8) & 0xFFFFFFFF));
$l18 = (int)(($l3 < -6917529027641081856));
if ((((($l18) ? (((($l3 >> 56) & 255)) & 31) : $t625) !== 2))) { goto B2323; }
$t627 = namespace\__loadI32($l2);
$l18 = ($l18) ? $l2 : $t627;
if ((((namespace\__loadI3216U($l18)) === 18516))) { goto B2322; }
if ((((namespace\__loadI3216U($l18)) !== 17492))) { goto B2323; }
$l17 = (namespace\__loadI328U((($l2 + 108) & 0xFFFFFFFF))) ^ 1;
B2323:
if ((($l8 === 1))) { goto B2322; }
if (($l17 & 1)) { goto B2322; }
if ((!(($l8 ^ \PHP_INT_MIN) < ($l29 ^ \PHP_INT_MIN)))) { goto B2249; }
if ((((namespace\__loadI64($l16)) !== 0))) { goto B2322; }
if ((((namespace\__loadI32($l4)) === 0))) { goto B2321; }
B2322:
namespace\__storeI32($l4, (F100::run($l12)));
if ((($l11 < 3))) { goto B2321; }
$t642 = namespace\__loadI64($l0 + 576);
if ((!(($l8 ^ \PHP_INT_MIN) < ($t642 ^ \PHP_INT_MIN)))) { goto B2250; }
$l2 = (namespace\__loadI32((((((namespace\__loadI32($l0 + 568)) + $l7) & 0xFFFFFFFF) + 96) & 0xFFFFFFFF)));
if ((!(($l2 ^ \PHP_INT_MIN) < ($l27 ^ \PHP_INT_MIN)))) { goto B2251; }
namespace\__storeI32((($l15 + (($l2 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), 1);
B2321:
$l16 = ($l16 + 4294967272) & 0xFFFFFFFF;
$l4 = ($l4 + 4294967292) & 0xFFFFFFFF;
$l7 = ($l7 + 4294967184) & 0xFFFFFFFF;
$l8 = (\is_int($v64 = $l8 + -1) ? $v64 : namespace\__add64($l8, -1));
continue 1;
}
B2255:
if ((((namespace\__loadI328U($l0 + 866)) !== 1))) { goto B2377; }
F422::run($l0);
$l8 = (namespace\__loadI6432U($l0 + 480));
if (((((int)(($l8 === 0))) === 0))) { goto B2383; }
$l7 = 0;
goto B2382;
B2383:
$l7 = ((namespace\f272($l8, 8, 1989836307)) & 0xFFFFFFFF);
B2382:
if ((((namespace\__loadI64($l0 + 656)) === 0))) { goto B2394; }
namespace\f85((namespace\__loadI6432U($l0 + 640)));
B2394:
namespace\__store24($l0 + 640, $l8, $l8, $l7);
B2377:
$l20 = (($l9 + 1184) & 0xFFFFFFFF) | 4;
$t655 = namespace\__loadI328U($l0 + 560);
$l22 = (200 >> ($t655 & 31)) & 1;
$l6 = 1;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l28 = $l6;
if ((($l28 === $l27))) { goto B2421; }
$l6 = (\is_int($v64 = $l28 + 1) ? $v64 : namespace\__add64($l28, 1));
$l4 = ($l28 & 0xFFFFFFFF);
$l18 = ($l15 + (($l4 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
if ((((namespace\__loadI32($l18)) === 0))) { continue 1; }
$t659 = namespace\__loadI64($l0 + 576);
if ((!(($l28 ^ \PHP_INT_MIN) < ($t659 ^ \PHP_INT_MIN)))) { goto B2420; }
$l7 = ((namespace\__loadI32($l0 + 568)) + ((($l4 * 112) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l2 = (namespace\__loadI32($l7 + 96));
if ((!(($l2 ^ \PHP_INT_MIN) < ($l27 ^ \PHP_INT_MIN)))) { goto B2419; }
namespace\__storeI64($l9 + 896, 0);
namespace\__storeI64($l9 + 904, 0);
namespace\__storeI64($l9 + 912, 0);
$l2 = (namespace\__loadI32((($l15 + (($l2 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)));
namespace\f98(($l9 + 896) & 0xFFFFFFFF, 1089201, 25);
$t665 = namespace\__loadI32($l7);
$l8 = (namespace\__loadI64($l7 + 16));
$l16 = (int)(($l8 < -6917529027641081856));
$t667 = namespace\__loadI64($l7 + 8);
namespace\f98(($l9 + 896) & 0xFFFFFFFF, ($l16) ? $l7 : $t665, ($l16) ? (((($l8 >> 56) & 255)) & 31) : $t667);
namespace\f98(($l9 + 896) & 0xFFFFFFFF, 1093818, 4);
F1991::run(($l9 + 896) & 0xFFFFFFFF, $l2);
$l8 = (namespace\__loadI64($l7 + 16));
$t669 = namespace\__loadI64($l7 + 8);
$l2 = (int)(($l8 < -6917529027641081856));
if ((((($l2) ? (((($l8 >> 56) & 255)) & 31) : $t669) !== 4))) { goto B2454; }
$t671 = namespace\__loadI32($l7);
if ((((namespace\__loadI32((($l2) ? $l7 : $t671))) !== 1702129486))) { goto B2454; }
namespace\f98(($l9 + 896) & 0xFFFFFFFF, 1089292, 11);
F713::run(($l9 + 896) & 0xFFFFFFFF, $l28);
namespace\f99(($l9 + 896) & 0xFFFFFFFF, 41);
B2454:
$l8 = (namespace\__loadI64((($l7 + 40) & 0xFFFFFFFF)));
$t675 = namespace\__loadI64((($l7 + 32) & 0xFFFFFFFF));
if (((((($l8 < -6917529027641081856)) ? (((($l8 >> 56) & 255)) & 31) : $t675) === 0))) { goto B2469; }
namespace\f98(($l9 + 896) & 0xFFFFFFFF, 1092336, 6);
F1773::run(($l9 + 896) & 0xFFFFFFFF, ($l7 + 24) & 0xFFFFFFFF);
B2469:
$l8 = (namespace\__loadI64((($l7 + 64) & 0xFFFFFFFF)));
$t678 = namespace\__loadI64((($l7 + 56) & 0xFFFFFFFF));
if (((((($l8 < -6917529027641081856)) ? (((($l8 >> 56) & 255)) & 31) : $t678) === 0))) { goto B2478; }
namespace\f98(($l9 + 896) & 0xFFFFFFFF, 1093137, 7);
F1773::run(($l9 + 896) & 0xFFFFFFFF, ($l7 + 48) & 0xFFFFFFFF);
B2478:
$l8 = (namespace\__loadI64((($l7 + 88) & 0xFFFFFFFF)));
$t681 = namespace\__loadI64((($l7 + 80) & 0xFFFFFFFF));
$l2 = (int)(($l8 < -6917529027641081856));
$l3 = ($l2) ? (((($l8 >> 56) & 255)) & 31) : $t681;
if ((($l3 === 0))) { goto B2487; }
namespace\__storeI64($l9 + 1192, $l3);
namespace\__storeI32($l9 + 1188, 0);
$l16 = (int)(($l8 === 0));
namespace\__storeI64($l9 + 1200, ($l16) ? 0 : -5764607523034234880);
$t683 = namespace\__loadI32($l7 + 72);
namespace\__storeI32($l9 + 1184, ($l2) ? (($l7 + 72) & 0xFFFFFFFF) : $t683);
if (($l16)) { goto B2416; }
namespace\f73(($l9 + 1184) & 0xFFFFFFFF);
goto B2416;
B2487:
if ((($l22 === 0))) { goto B2417; }
$l8 = (namespace\__loadI64($l7 + 16));
$t687 = namespace\__loadI64($l7 + 8);
$l2 = (int)(($l8 < -6917529027641081856));
if ((((($l2) ? (((($l8 >> 56) & 255)) & 31) : $t687) !== 2))) { goto B2417; }
$t689 = namespace\__loadI32($l7);
if ((((namespace\__loadI3216U((($l2) ? $l7 : $t689))) !== 18516))) { goto B2417; }
namespace\__store24($l9 + 1184, 0, 6, 1054910);
goto B2416;
B2421:
$t692 = namespace\__loadI64($l9 + 1272);
F2526::run($l1, $l29, $t692);
$t693 = namespace\__loadI64($l9 + 1128);
F2527::run($l5, $l13, $t693);
$l3 = 0;
namespace\__zero24($l9 + 872);
namespace\f98(($l9 + 872) & 0xFFFFFFFF, 1061577, 29);
$t694 = namespace\__loadI32((($l15 + 4) & 0xFFFFFFFF));
F1991::run(($l9 + 872) & 0xFFFFFFFF, $t694);
namespace\f98(($l9 + 872) & 0xFFFFFFFF, 1061321, 24);
$l11 = (namespace\__loadI64($l0 + 368));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l3 === $l11))) { goto B2541; }
$t697 = namespace\__loadI64($l0 + 368);
if (((($l3 ^ \PHP_INT_MIN) < ($t697 ^ \PHP_INT_MIN)))) { goto B2540; }
namespace\f48(994918153, 404);
namespace\__trap();
B2541:
namespace\f85($l14 & 4294967295);
namespace\f98(($l9 + 872) & 0xFFFFFFFF, 1091923, 25);
$t699 = namespace\__loadI64($l0 + 368);
F713::run(($l9 + 872) & 0xFFFFFFFF, $t699);
namespace\f98(($l9 + 872) & 0xFFFFFFFF, 1068703, 3);
F434::run($l12, $l21, ($l9 + 872) & 0xFFFFFFFF);
if ((((namespace\__loadI328U($l0 + 866)) === 0))) { goto B2150; }
F2462::run($l0);
goto B2150;
B2540:
$l7 = (namespace\__loadI32($l0 + 360));
namespace\f99(($l9 + 872) & 0xFFFFFFFF, 32);
F713::run(($l9 + 872) & 0xFFFFFFFF, $l3);
$l2 = ($l7 + (namespace\__mul32((($l3 & 0xFFFFFFFF)), 40))) & 0xFFFFFFFF;
if (((namespace\__loadI328U($l2 + 32)))) { goto B2566; }
namespace\f98(($l9 + 872) & 0xFFFFFFFF, 1061664, 2);
B2566:
$l3 = (\is_int($v64 = $l3 + 1) ? $v64 : namespace\__add64($l3, 1));
$l8 = (namespace\__loadI64($l2 + 8));
$l7 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l8 === 0))) { goto B2577; }
namespace\f99(($l9 + 872) & 0xFFFFFFFF, 32);
$l4 = (namespace\__loadI32((((namespace\__loadI32($l2)) + $l7) & 0xFFFFFFFF)));
if ((!(($l4 ^ \PHP_INT_MIN) < ($l27 ^ \PHP_INT_MIN)))) { goto B2418; }
$t710 = namespace\__loadI32((($l15 + (($l4 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
F1991::run(($l9 + 872) & 0xFFFFFFFF, $t710);
$l8 = (\is_int($v64 = $l8 + -1) ? $v64 : namespace\__add64($l8, -1));
$l7 = ($l7 + 4) & 0xFFFFFFFF;
continue 1;
}
B2577:
if (((namespace\__loadI328U($l2 + 32)))) { continue 1; }
namespace\f99(($l9 + 872) & 0xFFFFFFFF, 93);
continue 1;
}
B2420:
namespace\f48(994918153, 246);
namespace\__trap();
B2419:
namespace\f48(994918153, 252);
namespace\__trap();
B2418:
namespace\f48(994918153, 435);
namespace\__trap();
B2417:
namespace\__storeI64($l20, 0);
namespace\__storeI64($l20 + 8, 0);
namespace\__storeI32($l20 + 16, 0);
namespace\__storeI32($l9 + 1184, 1098060);
B2416:
namespace\__storeI64($l9 + 960, (namespace\__loadI64($l9 + 1200)));
namespace\__storeI64($l9 + 952, (namespace\__loadI64($l9 + 1192)));
namespace\__storeI64($l9 + 944, (namespace\__loadI64($l9 + 1184)));
$l2 = (namespace\__loadI32($l7 + 100));
if ((($l2 > 1))) { goto B2623; }
if ((((namespace\__loadI32($l7 + 104)) > 1))) { goto B2623; }
$l8 = (namespace\__loadI64($l9 + 1200));
$t721 = namespace\__loadI64($l9 + 1192);
if (((((($l8 < -6917529027641081856)) ? (((($l8 >> 56) & 255)) & 31) : $t721) !== 0))) { goto B2623; }
if ((((namespace\__loadI64($l9 + 960)) < 1))) { goto B2622; }
namespace\f64(($l9 + 944) & 0xFFFFFFFF);
goto B2622;
B2623:
namespace\f98(($l9 + 896) & 0xFFFFFFFF, 1059078, 16);
if ((($l2 < 2))) { goto B2643; }
namespace\f98(($l9 + 896) & 0xFFFFFFFF, 1092887, 10);
F713::run(($l9 + 896) & 0xFFFFFFFF, $l2);
B2643:
$l7 = (namespace\__loadI32($l7 + 104));
if ((($l7 < 2))) { goto B2649; }
namespace\f98(($l9 + 896) & 0xFFFFFFFF, 1092898, 10);
F713::run(($l9 + 896) & 0xFFFFFFFF, $l7);
B2649:
$l8 = (namespace\__loadI64($l9 + 1200));
$t729 = namespace\__loadI64($l9 + 1192);
if (((((($l8 < -6917529027641081856)) ? (((($l8 >> 56) & 255)) & 31) : $t729) === 0))) { goto B2659; }
namespace\f98(($l9 + 896) & 0xFFFFFFFF, 1089191, 9);
$t731 = namespace\__loadI32($l9 + 944);
$l8 = (namespace\__loadI64($l9 + 960));
$l7 = (int)(($l8 < -6917529027641081856));
$t733 = namespace\__loadI64($l9 + 952);
namespace\f98(($l9 + 896) & 0xFFFFFFFF, ($l7) ? (($l9 + 944) & 0xFFFFFFFF) : $t731, ($l7) ? (((($l8 >> 56) & 255)) & 31) : $t733);
if ((($l8 >= 1))) { goto B2658; }
goto B2657;
B2659:
if ((((namespace\__loadI64($l9 + 960)) < 1))) { goto B2657; }
B2658:
namespace\f64(($l9 + 944) & 0xFFFFFFFF);
B2657:
namespace\f98(($l9 + 896) & 0xFFFFFFFF, 1068703, 3);
B2622:
namespace\f98(($l9 + 896) & 0xFFFFFFFF, 1061601, 5);
if ((!(($l28 ^ \PHP_INT_MIN) < ($l29 ^ \PHP_INT_MIN)))) { goto B2685; }
$l19 = (($l4 * 24) & 0xFFFFFFFF);
$l17 = ($l1 + $l19) & 0xFFFFFFFF;
$l16 = ($l17 + 8) & 0xFFFFFFFF;
$l3 = (namespace\__loadI64($l16));
$l8 = 0;
$l7 = 4;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l3 === $l8))) { goto B2695; }
$t740 = namespace\__loadI64($l16);
if ((!(($l8 ^ \PHP_INT_MIN) < ($t740 ^ \PHP_INT_MIN)))) { goto B2413; }
$t742 = namespace\__loadI64($l0 + 368);
$l2 = ((namespace\__loadI32($l17)) + $l7) & 0xFFFFFFFF;
$l4 = (namespace\__loadI32((($l2 + 4294967292) & 0xFFFFFFFF)));
if ((!(($l4 ^ \PHP_INT_MIN) < ($t742 ^ \PHP_INT_MIN)))) { goto B2412; }
$l4 = ((namespace\__loadI32($l0 + 360)) + ((($l4 * 40) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if ((((namespace\__loadI328U($l4 + 32)) !== 1))) { goto B2712; }
namespace\f98(($l9 + 896) & 0xFFFFFFFF, 1092988, 21);
$l2 = (namespace\__loadI32($l4 + 28));
goto B2711;
B2712:
$l11 = (namespace\__loadI6432U($l2));
namespace\f98(($l9 + 896) & 0xFFFFFFFF, 1094152, 21);
F713::run(($l9 + 896) & 0xFFFFFFFF, $l11);
$l2 = (namespace\__loadI32($l4 + 28));
if ((($l2 === 0))) { goto B2710; }
namespace\f98(($l9 + 896) & 0xFFFFFFFF, 1092909, 6);
B2711:
F1991::run(($l9 + 896) & 0xFFFFFFFF, $l2);
B2710:
namespace\f98(($l9 + 896) & 0xFFFFFFFF, 1093145, 5);
$t753 = namespace\__loadI32($l4 + 24);
F1991::run(($l9 + 896) & 0xFFFFFFFF, $t753);
namespace\f98(($l9 + 896) & 0xFFFFFFFF, 1068703, 3);
$l8 = (\is_int($v64 = $l8 + 1) ? $v64 : namespace\__add64($l8, 1));
$l7 = ($l7 + 8) & 0xFFFFFFFF;
continue 1;
}
B2695:
if ((!(($l28 ^ \PHP_INT_MIN) < ($l13 ^ \PHP_INT_MIN)))) { goto B2411; }
$l2 = ($l5 + $l19) & 0xFFFFFFFF;
$l4 = ($l2 + 8) & 0xFFFFFFFF;
$l3 = (namespace\__loadI64($l4));
$l8 = 0;
$l7 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l3 === $l8))) { goto B2752; }
namespace\f99(($l9 + 896) & 0xFFFFFFFF, 32);
$t757 = namespace\__loadI64($l4);
if ((!(($l8 ^ \PHP_INT_MIN) < ($t757 ^ \PHP_INT_MIN)))) { goto B2410; }
$t760 = namespace\__loadI32((((namespace\__loadI32($l2)) + $l7) & 0xFFFFFFFF));
F1991::run(($l9 + 896) & 0xFFFFFFFF, $t760);
$l7 = ($l7 + 4) & 0xFFFFFFFF;
$l8 = (\is_int($v64 = $l8 + 1) ? $v64 : namespace\__add64($l8, 1));
continue 1;
}
B2752:
namespace\f98(($l9 + 896) & 0xFFFFFFFF, 1068537, 5);
$t761 = namespace\__loadI32($l18);
F434::run($l12, $t761, ($l9 + 896) & 0xFFFFFFFF);
if (((((namespace\__loadI64($l0 + 464)) ^ \PHP_INT_MIN) < (128 ^ \PHP_INT_MIN)))) { continue 1; }
F2462::run($l0);
continue 1;
B2685:
break;
}
namespace\f48(994918153, 326);
namespace\__trap();
B2413:
namespace\f48(994918153, 331);
namespace\__trap();
B2412:
namespace\f48(994918153, 338);
namespace\__trap();
B2411:
namespace\f48(994918153, 347);
namespace\__trap();
B2410:
namespace\f48(994918153, 357);
namespace\__trap();
B2254:
namespace\f48(994918153, 201);
namespace\__trap();
B2253:
namespace\f48(994918153, 184);
namespace\__trap();
B2252:
namespace\f48(994918153, 164);
namespace\__trap();
B2251:
namespace\f48(994918153, 144);
namespace\__trap();
B2250:
namespace\f48(994918153, 148);
namespace\__trap();
B2249:
namespace\f48(994918153, 123);
namespace\__trap();
B2248:
namespace\f48(994918153, 91);
namespace\__trap();
B2192:
namespace\f48(994918153, 60);
namespace\__trap();
B2191:
namespace\f48(994918153, 49);
namespace\__trap();
B2190:
namespace\f48(994918153, 55);
namespace\__trap();
B2189:
namespace\f48(994918153, 40);
namespace\__trap();
B2150:
$l8 = (namespace\__loadI64($l0 + 552));
$t765 = namespace\__loadI64($l0 + 544);
if (((((($l8 < -6917529027641081856)) ? (((($l8 >> 56) & 255)) & 31) : $t765) === 0))) { goto B2829; }
$l8 = (namespace\__loadI64($l0 + 552));
namespace\__storeI64($l9 + 344, $l8);
namespace\__storeI64($l9 + 336, (namespace\__loadI64($l0 + 544)));
namespace\__storeI64($l9 + 328, (namespace\__loadI64($l0 + 536)));
if ((($l8 > 0))) { goto B2842; }
if ((($l8 !== -5764607523034234880))) { goto B2828; }
B2842:
namespace\f73(($l9 + 328) & 0xFFFFFFFF);
goto B2828;
B2829:
$l8 = (namespace\__loadI64($l0 + 608));
$t773 = namespace\__loadI64($l0 + 600);
if (((((($l8 < -6917529027641081856)) ? (((($l8 >> 56) & 255)) & 31) : $t773) === 0))) { goto B2851; }
$l8 = (namespace\__loadI64($l0 + 608));
namespace\__storeI64($l9 + 344, $l8);
namespace\__storeI64($l9 + 336, (namespace\__loadI64($l0 + 600)));
namespace\__storeI64($l9 + 328, (namespace\__loadI64($l0 + 592)));
if ((($l8 > 0))) { goto B2864; }
if ((($l8 !== -5764607523034234880))) { goto B2828; }
B2864:
namespace\f73(($l9 + 328) & 0xFFFFFFFF);
goto B2828;
B2851:
namespace\__storeI64($l9 + 332, 0);
namespace\__storeI32($l9 + 328, 1098060);
namespace\__storeI64($l9 + 340, 0);
namespace\__storeI32($l9 + 348, 0);
B2828:
namespace\__storeI64($l9 + 408, (namespace\__loadI64($l9 + 344)));
namespace\__storeI64($l9 + 400, (namespace\__loadI64($l9 + 336)));
namespace\__storeI64($l9 + 392, (namespace\__loadI64($l9 + 328)));
$l4 = (namespace\__loadI32($l0 + 840));
$l7 = (namespace\__loadI32($l0 + 844));
namespace\__zero24($l9 + 944);
F429::run(($l9 + 944) & 0xFFFFFFFF, 1247504, $l7);
if (((($l30 & 255) !== 1))) { goto B2892; }
F429::run(($l9 + 944) & 0xFFFFFFFF, 1247144, (((($l30 >> 32) & 4294967295)) & 0xFFFFFFFF));
B2892:
if ((($l26 === 0))) { goto B2897; }
F429::run(($l9 + 944) & 0xFFFFFFFF, 1247720, $l26);
B2897:
if ((($l25 === 0))) { goto B2902; }
F429::run(($l9 + 944) & 0xFFFFFFFF, 1245248, $l25);
namespace\f98(($l9 + 944) & 0xFFFFFFFF, 1060980, 4);
B2902:
$l7 = (int)(($l31 === 0));
if (((($l32 & 255) !== 1))) { goto B2909; }
F429::run(($l9 + 944) & 0xFFFFFFFF, 1247480, (((($l32 >> 32) & 4294967295)) & 0xFFFFFFFF));
B2909:
if (($l7)) { goto B2914; }
F432::run(($l9 + 944) & 0xFFFFFFFF, 1247960, ($l7) ? 1299392 : $l40, $l31);
B2914:
if ((($l21 === 0))) { goto B2919; }
namespace\f98(($l9 + 944) & 0xFFFFFFFF, 1092031, 46);
F1991::run(($l9 + 944) & 0xFFFFFFFF, $l21);
namespace\f98(($l9 + 944) & 0xFFFFFFFF, 1068455, 47);
B2919:
F2359::run(($l9 + 944) & 0xFFFFFFFF, 1245896, ($l9 + 392) & 0xFFFFFFFF);
namespace\f98(($l9 + 944) & 0xFFFFFFFF, 1068703, 3);
namespace\__storeI64($l9 + 272, (namespace\__loadI64($l9 + 960)));
namespace\__storeI64($l9 + 264, (namespace\__loadI64($l9 + 952)));
namespace\__storeI64($l9 + 256, (namespace\__loadI64($l9 + 944)));
if ((((namespace\__loadI64($l9 + 408)) < 1))) { goto B2934; }
namespace\f64(($l9 + 392) & 0xFFFFFFFF);
B2934:
if (($l41)) { goto B2940; }
namespace\f85($l40);
B2940:
F434::run($l12, $l4, ($l9 + 256) & 0xFFFFFFFF);
F422::run($l0);
if ((((int)((($l10 & 255) === 0))) & $l24)) { goto B2948; }
$l7 = (namespace\__loadI32($l0 + 712));
$l3 = (namespace\__loadI6432U($l0 + 480));
$l11 = (namespace\__loadI64($l0 + 744));
$l8 = (namespace\__loadI64($l0 + 720));
namespace\f97(($l9 + 944) & 0xFFFFFFFF, namespace\__add64(($l8 << (3 & 63)), 256));
namespace\f98(($l9 + 944) & 0xFFFFFFFF, 1049796, 15);
$t802 = namespace\__loadI32($l9 + 488);
$l28 = (namespace\__loadI64($l9 + 504));
$l4 = (int)(($l28 < -6917529027641081856));
$t804 = namespace\__loadI64($l9 + 496);
namespace\f98(($l9 + 944) & 0xFFFFFFFF, ($l4) ? (($l9 + 488) & 0xFFFFFFFF) : $t802, ($l4) ? (((($l28 >> 56) & 255)) & 31) : $t804);
namespace\f99(($l9 + 944) & 0xFFFFFFFF, 124);
$t805 = namespace\__loadI32($l9 + 512);
$l28 = (namespace\__loadI64($l9 + 528));
$l4 = (int)(($l28 < -6917529027641081856));
$t807 = namespace\__loadI64($l9 + 520);
namespace\f98(($l9 + 944) & 0xFFFFFFFF, ($l4) ? $l42 : $t805, ($l4) ? (((($l28 >> 56) & 255)) & 31) : $t807);
namespace\f99(($l9 + 944) & 0xFFFFFFFF, 124);
$t808 = namespace\__loadI32($l9 + 536);
$l28 = (namespace\__loadI64($l9 + 552));
$l4 = (int)(($l28 < -6917529027641081856));
$t810 = namespace\__loadI64($l9 + 544);
namespace\f98(($l9 + 944) & 0xFFFFFFFF, ($l4) ? $l43 : $t808, ($l4) ? (((($l28 >> 56) & 255)) & 31) : $t810);
namespace\f99(($l9 + 944) & 0xFFFFFFFF, 124);
$t811 = namespace\__loadI32($l9 + 464);
$l28 = (namespace\__loadI64($l9 + 480));
$l4 = (int)(($l28 < -6917529027641081856));
$t813 = namespace\__loadI64($l9 + 472);
namespace\f98(($l9 + 944) & 0xFFFFFFFF, ($l4) ? (($l9 + 464) & 0xFFFFFFFF) : $t811, ($l4) ? (((($l28 >> 56) & 255)) & 31) : $t813);
namespace\f99(($l9 + 944) & 0xFFFFFFFF, 124);
$t814 = namespace\__loadI648U($l0 + 560);
F713::run(($l9 + 944) & 0xFFFFFFFF, $t814);
namespace\f99(($l9 + 944) & 0xFFFFFFFF, 124);
F713::run(($l9 + 944) & 0xFFFFFFFF, $l11);
namespace\f99(($l9 + 944) & 0xFFFFFFFF, 124);
F713::run(($l9 + 944) & 0xFFFFFFFF, $l3);
$l7 = (($l8 === 0)) ? 1299392 : $l7;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l8 === 0))) { goto B2996; }
$t816 = namespace\__loadI64($l7);
F2528::run(($l9 + 944) & 0xFFFFFFFF, $t816);
$l8 = (\is_int($v64 = $l8 + -1) ? $v64 : namespace\__add64($l8, -1));
$l7 = ($l7 + 8) & 0xFFFFFFFF;
continue 1;
}
B2996:
$l7 = (namespace\__loadI32($l0 + 488));
$l8 = (namespace\__loadI64($l0 + 496));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l8 === 0))) { goto B3012; }
$t820 = namespace\__loadI32($l7);
$l3 = (namespace\__loadI64((($l7 + 16) & 0xFFFFFFFF)));
$l4 = (int)(($l3 < -6917529027641081856));
$t822 = namespace\__loadI64((($l7 + 8) & 0xFFFFFFFF));
namespace\f98(($l9 + 944) & 0xFFFFFFFF, ($l4) ? $l7 : $t820, ($l4) ? (((($l3 >> 56) & 255)) & 31) : $t822);
$t823 = namespace\__loadI64((($l7 + 80) & 0xFFFFFFFF));
F2528::run(($l9 + 944) & 0xFFFFFFFF, $t823);
$l8 = (\is_int($v64 = $l8 + -1) ? $v64 : namespace\__add64($l8, -1));
$l7 = ($l7 + 104) & 0xFFFFFFFF;
continue 1;
}
B3012:
$l7 = (namespace\__loadI32($l9 + 944));
$l8 = (namespace\__loadI64($l9 + 952));
F1728::run(($l9 + 24) & 0xFFFFFFFF, (($l8 === 0)) ? 1299392 : $l7, $l8);
$l8 = (namespace\__loadI64($l9 + 32));
$l3 = (namespace\__loadI64($l9 + 24));
if ((((namespace\__loadI64($l9 + 960)) === 0))) { goto B3039; }
namespace\f85($l7);
B3039:
namespace\__storeI64($l9 + 376, $l3);
namespace\__storeI64($l9 + 384, $l8);
if ((((namespace\__loadI64($l9 + 480)) < 1))) { goto B3047; }
namespace\f64(($l9 + 464) & 0xFFFFFFFF);
B3047:
F403::run(($l9 + 488) & 0xFFFFFFFF);
namespace\f97(($l9 + 352) & 0xFFFFFFFF, 32);
F2424::run(($l9 + 352) & 0xFFFFFFFF, ($l9 + 376) & 0xFFFFFFFF);
F709::run($l9, ($l9 + 352) & 0xFFFFFFFF);
$l8 = (namespace\__loadI64($l9 + 16));
$l3 = (namespace\__loadI64($l9 + 8));
$l7 = (namespace\__loadI32($l9));
if ((((namespace\__loadI64($l0 + 632)) < 1))) { goto B3063; }
namespace\f64(($l0 + 616) & 0xFFFFFFFF);
B3063:
namespace\__store24($l0 + 616, $l8, $l3, $l7);
goto B2947;
B2948:
if ((((namespace\__loadI64($l9 + 480)) < 1))) { goto B3075; }
namespace\f64(($l9 + 464) & 0xFFFFFFFF);
B3075:
F403::run(($l9 + 488) & 0xFFFFFFFF);
B2947:
if ((((namespace\__loadI64($l0 + 648)) === 0))) { goto B3083; }
$l1 = (F100::run($l12));
$l8 = (namespace\__loadI64($l0 + 832));
$t843 = namespace\__loadI64($l0 + 696);
$l28 = (\is_int($v64 = $l8 + $t843) ? $v64 : namespace\__add64($l8, $t843));
if (((($l28 ^ \PHP_INT_MIN) < ($l8 ^ \PHP_INT_MIN)))) { goto B3089; }
$l2 = ($l0 + 712) & 0xFFFFFFFF;
$l8 = $l1;
F2110::run($l2, $l8);
$l3 = (namespace\__loadI64($l0 + 720));
if ((!(($l8 ^ \PHP_INT_MIN) < ($l3 ^ \PHP_INT_MIN)))) { goto B3099; }
$l7 = (namespace\__loadI32($l0 + 712));
if ((((namespace\__loadI64($l0 + 728)) !== 0))) { goto B3106; }
namespace\__store24($l9 + 944, 0, $l3, $l7);
F576::run(($l9 + 944) & 0xFFFFFFFF, $l3, $l3, 2601612005);
$l7 = (namespace\__loadI32($l9 + 944));
$l8 = (namespace\__loadI64($l9 + 952));
namespace\__store24($l0 + 712, (namespace\__loadI64($l9 + 960)), $l8, $l7);
B3106:
$l15 = ($l0 + 688) & 0xFFFFFFFF;
namespace\__storeI64((($l7 + (($l1 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), $l28);
$l11 = (namespace\__loadI6432U($l0 + 480));
namespace\f97(($l9 + 944) & 0xFFFFFFFF, (\is_int($v64 = $l11 * 11) ? $v64 : namespace\__mul64($l11, 11)));
namespace\f99(($l9 + 944) & 0xFFFFFFFF, 0);
F1632::run(($l9 + 944) & 0xFFFFFFFF, 0);
F702::run(($l9 + 944) & 0xFFFFFFFF, 65535);
$l3 = (((1 ^ \PHP_INT_MIN) < ($l11 ^ \PHP_INT_MIN))) ? $l11 : 1;
$l7 = 8;
$l8 = 1;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l3 === $l8))) { goto B3143; }
$t855 = namespace\__loadI64($l0 + 648);
if ((!(($l8 ^ \PHP_INT_MIN) < ($t855 ^ \PHP_INT_MIN)))) { goto B3140; }
if ((((namespace\__loadI32((((namespace\__loadI32($l0 + 640)) + $l7) & 0xFFFFFFFF))) === 0))) { goto B3140; }
namespace\f99(($l9 + 944) & 0xFFFFFFFF, 2);
$t860 = namespace\__loadI64($l0 + 648);
if ((!(($l8 ^ \PHP_INT_MIN) < ($t860 ^ \PHP_INT_MIN)))) { goto B3142; }
$t863 = namespace\__loadI6432U((((namespace\__loadI32($l0 + 640)) + $l7) & 0xFFFFFFFF));
F2528::run(($l9 + 944) & 0xFFFFFFFF, $t863);
$t864 = namespace\__loadI64($l0 + 648);
if ((!(($l8 ^ \PHP_INT_MIN) < ($t864 ^ \PHP_INT_MIN)))) { goto B3141; }
$l4 = (namespace\__loadI3216U((((((namespace\__loadI32($l0 + 640)) + $l7) & 0xFFFFFFFF) + 4) & 0xFFFFFFFF)));
goto B3139;
B3143:
namespace\__zero24($l9 + 1184);
namespace\f98(($l9 + 1184) & 0xFFFFFFFF, 1093151, 29);
F713::run(($l9 + 1184) & 0xFFFFFFFF, $l11);
namespace\f98(($l9 + 1184) & 0xFFFFFFFF, 1092078, 7);
$t868 = namespace\__loadI32($l0 + 840);
F1991::run(($l9 + 1184) & 0xFFFFFFFF, $t868);
namespace\f98(($l9 + 1184) & 0xFFFFFFFF, 1092860, 7);
$t869 = namespace\__loadI32($l0 + 848);
F1991::run(($l9 + 1184) & 0xFFFFFFFF, $t869);
$l8 = (namespace\__loadI64($l0 + 632));
$t871 = namespace\__loadI64($l0 + 624);
if (((((($l8 < -6917529027641081856)) ? (((($l8 >> 56) & 255)) & 31) : $t871) === 0))) { goto B3179; }
namespace\f98(($l9 + 1184) & 0xFFFFFFFF, 1068934, 7);
$l7 = ($l0 + 616) & 0xFFFFFFFF;
$t873 = namespace\__loadI32($l0 + 616);
$l8 = (namespace\__loadI64($l0 + 632));
$l4 = (int)(($l8 < -6917529027641081856));
$t875 = namespace\__loadI64($l0 + 624);
namespace\f98(($l9 + 1184) & 0xFFFFFFFF, ($l4) ? $l7 : $t873, ($l4) ? (((($l8 >> 56) & 255)) & 31) : $t875);
namespace\f98(($l9 + 1184) & 0xFFFFFFFF, 1069069, 3);
$t876 = namespace\__loadI32($l0 + 616);
$l8 = (namespace\__loadI64($l0 + 632));
$l4 = (int)(($l8 < -6917529027641081856));
$t878 = namespace\__loadI64($l0 + 624);
namespace\f98(($l9 + 1184) & 0xFFFFFFFF, ($l4) ? $l7 : $t876, ($l4) ? (((($l8 >> 56) & 255)) & 31) : $t878);
namespace\f98(($l9 + 1184) & 0xFFFFFFFF, 1060982, 2);
B3179:
$l7 = (namespace\__loadI32($l9 + 1184));
$l8 = (namespace\__loadI64($l9 + 1192));
$l4 = (namespace\__loadI32($l9 + 944));
$l3 = (namespace\__loadI64($l9 + 952));
F1917::run(($l9 + 1112) & 0xFFFFFFFF, (($l8 === 0)) ? 1299392 : $l7, $l8, (($l3 === 0)) ? 1299392 : $l4, $l3, 1, $l12);
if ((((namespace\__loadI64($l9 + 1200)) === 0))) { goto B3211; }
namespace\f85($l7);
B3211:
if ((((namespace\__loadI64($l9 + 960)) === 0))) { goto B3217; }
namespace\f85($l4);
B3217:
F434::run($l12, $l1, ($l9 + 1112) & 0xFFFFFFFF);
F422::run($l0);
namespace\f98($l15, 1094872, 10);
F713::run($l15, $l28);
namespace\f98($l15, 1095612, 7);
goto B43;
B3142:
namespace\f48(1300806002, 68);
namespace\__trap();
B3141:
namespace\f48(1300806002, 75);
namespace\__trap();
B3140:
namespace\f99(($l9 + 944) & 0xFFFFFFFF, 1);
$t887 = namespace\__loadI64($l0 + 720);
if ((!(($l8 ^ \PHP_INT_MIN) < ($t887 ^ \PHP_INT_MIN)))) { goto B3136; }
$t890 = namespace\__loadI64((((namespace\__loadI32($l2)) + $l7) & 0xFFFFFFFF));
F2528::run(($l9 + 944) & 0xFFFFFFFF, $t890);
$l4 = 0;
B3139:
F698::run(($l9 + 944) & 0xFFFFFFFF, $l4);
$l8 = (\is_int($v64 = $l8 + 1) ? $v64 : namespace\__add64($l8, 1));
$l7 = ($l7 + 8) & 0xFFFFFFFF;
continue 1;
}
B3136:
namespace\f48(1300806002, 86);
namespace\__trap();
B3099:
namespace\f48(1300806002, 17);
namespace\__trap();
B3089:
namespace\f45(1300806002, 5);
namespace\__trap();
B3083:
$l29 = (namespace\__loadI6432U($l0 + 480));
$l3 = (\is_int($v64 = $l29 + -1) ? $v64 : namespace\__add64($l29, -1));
if (((($l29 ^ \PHP_INT_MIN) < ($l3 ^ \PHP_INT_MIN)))) { goto B42; }
$l15 = (namespace\__loadI32($l0 + 848));
$l16 = (namespace\__loadI32($l0 + 840));
$l8 = (namespace\__loadI64($l0 + 832));
$l2 = ($l0 + 712) & 0xFFFFFFFF;
F2110::run($l2, $l3);
$t896 = namespace\__loadI64($l0 + 696);
$l27 = (\is_int($v64 = $l8 + $t896) ? $v64 : namespace\__add64($l8, $t896));
if (((($l27 ^ \PHP_INT_MIN) < ($l8 ^ \PHP_INT_MIN)))) { goto B41; }
$l17 = ($l0 + 616) & 0xFFFFFFFF;
$l4 = ($l0 + 688) & 0xFFFFFFFF;
F433::run($l4, 1245392, $l29);
namespace\f98($l4, 1098030, 21);
$l1 = ($l9 + 953) & 0xFFFFFFFF;
$l28 = 1;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l28 === $l29))) { goto B3283; }
$t899 = namespace\__loadI64($l0 + 720);
if ((!(($l28 ^ \PHP_INT_MIN) < ($t899 ^ \PHP_INT_MIN)))) { goto B40; }
$l3 = (namespace\__loadI64((((namespace\__loadI32($l2)) + (((($l28 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)));
namespace\__storeI3216($l9 + 952, 12336);
namespace\__storeI64($l9 + 944, 3472328296227680304);
$l8 = -10;
$l7 = $l1;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l8 === 0))) { goto B3298; }
$l11 = namespace\__divu64($l3, 10);
namespace\__storeI328($l7, (((namespace\__add64(((\is_int($v64 = $l11 * 246) ? $v64 : namespace\__mul64($l11, 246))), $l3)) & 0xFFFFFFFF)) | 48);
$l8 = (\is_int($v64 = $l8 + 1) ? $v64 : namespace\__add64($l8, 1));
$l7 = ($l7 + 4294967295) & 0xFFFFFFFF;
$l3 = $l11;
continue 1;
}
B3298:
namespace\f213($l4, ($l9 + 944) & 0xFFFFFFFF, 10);
namespace\f98($l4, 1098019, 10);
$l28 = (\is_int($v64 = $l28 + 1) ? $v64 : namespace\__add64($l28, 1));
continue 1;
}
B3283:
F433::run($l4, 1245776, $l29);
F429::run($l4, 1245824, $l16);
F429::run($l4, 1246400, $l15);
$l8 = (namespace\__loadI64($l0 + 632));
$t905 = namespace\__loadI64($l0 + 624);
if (((((($l8 < -6917529027641081856)) ? (((($l8 >> 56) & 255)) & 31) : $t905) === 0))) { goto B3320; }
namespace\f98($l4, 1068934, 7);
$t907 = namespace\__loadI32($l0 + 616);
$l8 = (namespace\__loadI64($l0 + 632));
$l7 = (int)(($l8 < -6917529027641081856));
$l2 = ($l7) ? $l17 : $t907;
$t909 = namespace\__loadI64($l0 + 624);
$l8 = ($l7) ? (((($l8 >> 56) & 255)) & 31) : $t909;
namespace\f98($l4, $l2, $l8);
namespace\f98($l4, 1069069, 3);
namespace\f98($l4, $l2, $l8);
namespace\f98($l4, 1060982, 2);
B3320:
F433::run($l4, 1248104, $l27);
namespace\f98($l4, 1095612, 7);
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
