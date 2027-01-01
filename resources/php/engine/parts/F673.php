<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F673 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9, $l10) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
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
$l24 = 0.0;
$l25 = 0.0;
$l26 = 0.0;
$l27 = 0.0;
$l28 = 0.0;
$l29 = 0.0;
$l30 = 0.0;
$l11 = ($__bloodpdfEngineG0 - 5424) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l11;
$l12 = 0;
namespace\__fill($__bloodpdfEngineM, ($l11 + 288) & 0xFFFFFFFF, 0, 280);
$t0 = namespace\__loadI64($l2 + 264);
$l13 = (namespace\__loadI32($l1 + 84));
if ((!(($l13 ^ \PHP_INT_MIN) < ($t0 ^ \PHP_INT_MIN)))) { goto B25; }
$l12 = (namespace\__loadI328U((((((namespace\__loadI32($l2 + 256)) + ((($l13 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 3104) & 0xFFFFFFFF)));
B25:
$t5 = namespace\__loadI32($l1 + 92);
F446::run(($l11 + 1824) & 0xFFFFFFFF, $l7, $l8, $l2, $l3, $l4, $l5, $l12, $t5);
namespace\__storeI328($l11 + 5100, 1);
$l12 = (namespace\__loadI328U($l8 + 277));
namespace\__storeI328($l11 + 5101, $l12);
namespace\__storeI64($l11 + 5040, (namespace\__loadI64($l6 + 2768)));
$t8 = namespace\f74(($l11 + 4680) & 0xFFFFFFFF, 2808, 997549367);
namespace\__copy($__bloodpdfEngineM, $t8, $l6, 2808);
$l14 = (namespace\__loadI64($l9 + 8));
if ((($l14 === 0))) { goto B46; }
$l15 = (namespace\__loadI64($l11 + 4856));
$l16 = (\is_int($v64 = $l15 + $l14) ? $v64 : namespace\__add64($l15, $l14));
$l17 = (namespace\__loadI64($l11 + 4864));
if ((!(($l17 ^ \PHP_INT_MIN) < ($l16 ^ \PHP_INT_MIN)))) { goto B51; }
$t14 = namespace\__loadI6432U($l11 + 4848);
$l18 = $l17 << (1 & 63);
namespace\f78($l11, $t14, $l15, $l17, 232, ((($l18 ^ \PHP_INT_MIN) < ($l16 ^ \PHP_INT_MIN))) ? $l16 : $l18, 0, 1164100693);
namespace\__storeI32($l11 + 4852, 0);
namespace\__storeI64($l11 + 4864, (namespace\__loadI64($l11 + 16)));
namespace\__storeI6432($l11 + 4848, (namespace\__loadI64($l11)));
B51:
$l6 = ($l11 + 4848) & 0xFFFFFFFF;
$l17 = (namespace\__loadI64($l9 + 16));
$l16 = $l14;
$l5 = (namespace\__loadI32($l9));
$l9 = $l5;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l16 === 0))) { goto B75; }
namespace\__copy($__bloodpdfEngineM, ($l11 + 1600) & 0xFFFFFFFF, $l9, 224);
if ((($l17 !== 0))) { goto B81; }
F448::run(($l11 + 1600) & 0xFFFFFFFF);
B81:
$l2 = (namespace\f255($l6, 232, 997549367));
namespace\__storeI328($l2, 1);
namespace\__copy($__bloodpdfEngineM, ($l2 + 8) & 0xFFFFFFFF, ($l11 + 1600) & 0xFFFFFFFF, 224);
$t22 = namespace\__loadI64($l11 + 4856);
namespace\__storeI64($l11 + 4856, (\is_int($v64 = $t22 + 1) ? $v64 : namespace\__add64($t22, 1)));
$l16 = (\is_int($v64 = $l16 + -1) ? $v64 : namespace\__add64($l16, -1));
$l9 = ($l9 + 224) & 0xFFFFFFFF;
continue 1;
}
B75:
$l16 = (namespace\__loadI64(0 + 1299160));
$l15 = $l16 & 4294967295;
namespace\__storeI64(0 + 1299160, ((($l15 === 4294967295)) ? 4294967295 : ((\is_int($v64 = $l15 + 1) ? $v64 : namespace\__add64($l15, 1)))) | ($l16 & -4294967296));
F306::run($l5, ($l5) ? ((($l17 === 0)) ? $l14 : 0) : $l14, $l17);
namespace\__storeI6432(0 + 1299160, $l16);
goto B45;
B46:
$t24 = namespace\__loadI32($l9);
$t25 = namespace\__loadI64($l9 + 8);
$t26 = namespace\__loadI64($l9 + 16);
F306::run($t24, $t25, $t26);
B45:
$t27 = namespace\__loadI32($l11 + 4896);
$t28 = namespace\__loadI64($l11 + 4904);
$t29 = namespace\__loadI64($l11 + 4912);
F307::run($t27, $t28, $t29);
namespace\__storeI64($l11 + 4912, (namespace\__loadI64($l10 + 16)));
namespace\__storeI64($l11 + 4904, (namespace\__loadI64($l10 + 8)));
namespace\__storeI64($l11 + 4896, (namespace\__loadI64($l10)));
F96::run(($l11 + 728) & 0xFFFFFFFF, $l12);
$l9 = (namespace\__loadI328U($l8 + 273));
if ((($l9 === 0))) { goto B121; }
namespace\__zero24($l11 + 648);
namespace\__storeI64($l11 + 676, 0);
namespace\__storeI32($l11 + 672, 1098060);
namespace\__storeI64($l11 + 684, 0);
namespace\__storeI32($l11 + 692, 0);
namespace\__storeI64($l11 + 700, 0);
namespace\__storeI32($l11 + 696, 1098060);
namespace\__storeI64($l11 + 708, 0);
namespace\__storeI32($l11 + 716, 0);
namespace\__storeI328($l11 + 720, $l9);
F102::run(($l11 + 728) & 0xFFFFFFFF, ($l11 + 648) & 0xFFFFFFFF);
B121:
$t35 = namespace\f74(($l11 + 4704) & 0xFFFFFFFF, 872, 997549367);
namespace\__copy($__bloodpdfEngineM, $t35, ($l11 + 728) & 0xFFFFFFFF, 872);
$l19 = ($l11 + 3128) & 0xFFFFFFFF;
$l20 = ($l11 + 3968) & 0xFFFFFFFF;
$t36 = namespace\__loadI32($l11 + 4440);
$l16 = (namespace\__loadI64($l11 + 4448));
$l21 = (F453::run($l1, $l19, $l20, (($l16 === 0)) ? 1299392 : $t36, $l16));
$l10 = ($l11 + 5392) & 0xFFFFFFFF;
$l8 = ($l11 + 5360) & 0xFFFFFFFF;
$l12 = ($l11 + 5328) & 0xFFFFFFFF;
$l5 = ($l11 + 5296) & 0xFFFFFFFF;
$l4 = ($l11 + 5264) & 0xFFFFFFFF;
$l3 = ($l11 + 5232) & 0xFFFFFFFF;
$l13 = ($l11 + 5200) & 0xFFFFFFFF;
$l22 = ($l11 + 5168) & 0xFFFFFFFF;
$l23 = ((($l11 + 5104) & 0xFFFFFFFF) + 32) & 0xFFFFFFFF;
$l14 = (namespace\__loadI64($l7 + 32));
$l17 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l17 === $l14))) { goto B162; }
$l9 = ($l17 & 0xFFFFFFFF);
$l17 = (\is_int($v64 = $l17 + 1) ? $v64 : namespace\__add64($l17, 1));
$l2 = ((namespace\__loadI32($l7 + 24)) + ((($l9 * 920) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l16 = (namespace\__loadI64((($l2 + 680) & 0xFFFFFFFF)));
$t43 = namespace\__loadI64((($l2 + 672) & 0xFFFFFFFF));
if (((((($l16 < -6917529027641081856)) ? (((($l16 >> 56) & 255)) & 31) : $t43) !== 0))) { goto B169; }
if (((namespace\__loadI328U($l2 + 901)))) { goto B169; }
if (((namespace\__loadI328U($l2 + 912)))) { goto B169; }
if ((((namespace\__loadI328U($l2 + 911)) !== 1))) { continue 1; }
B169:
namespace\__storeI64($l23, (namespace\__loadI64($l2 + 352)));
namespace\__storeI64($l23 + 8, (namespace\__loadI64($l2 + 360)));
namespace\__storeI64($l23 + 16, (namespace\__loadI64($l2 + 368)));
namespace\__storeI64($l23 + 24, (namespace\__loadI64($l2 + 376)));
namespace\__storeI64($l22, (namespace\__loadI64($l2 + 384)));
namespace\__storeI64($l22 + 8, (namespace\__loadI64($l2 + 392)));
namespace\__storeI64($l22 + 16, (namespace\__loadI64($l2 + 400)));
namespace\__storeI64($l22 + 24, (namespace\__loadI64($l2 + 408)));
namespace\__storeI64($l11 + 5128, (namespace\__loadI64($l2 + 344)));
namespace\__storeI64($l11 + 5120, (namespace\__loadI64($l2 + 336)));
namespace\__storeI64($l11 + 5112, (namespace\__loadI64($l2 + 328)));
namespace\__storeI64($l11 + 5104, (namespace\__loadI64($l2 + 320)));
namespace\__storeI64($l13 + 24, (namespace\__loadI64($l2 + 440)));
namespace\__storeI64($l13 + 16, (namespace\__loadI64($l2 + 432)));
namespace\__storeI64($l13 + 8, (namespace\__loadI64($l2 + 424)));
namespace\__storeI64($l13, (namespace\__loadI64($l2 + 416)));
namespace\__storeI64($l3 + 24, (namespace\__loadI64($l2 + 472)));
namespace\__storeI64($l3 + 16, (namespace\__loadI64($l2 + 464)));
namespace\__storeI64($l3 + 8, (namespace\__loadI64($l2 + 456)));
namespace\__storeI64($l3, (namespace\__loadI64($l2 + 448)));
namespace\__storeI64($l4 + 24, (namespace\__loadI64($l2 + 504)));
namespace\__storeI64($l4 + 16, (namespace\__loadI64($l2 + 496)));
namespace\__storeI64($l4 + 8, (namespace\__loadI64($l2 + 488)));
namespace\__storeI64($l4, (namespace\__loadI64($l2 + 480)));
namespace\__storeI64($l5 + 24, (namespace\__loadI64($l2 + 536)));
namespace\__storeI64($l5 + 16, (namespace\__loadI64($l2 + 528)));
namespace\__storeI64($l5 + 8, (namespace\__loadI64($l2 + 520)));
namespace\__storeI64($l5, (namespace\__loadI64($l2 + 512)));
namespace\__storeI64($l12 + 24, (namespace\__loadI64($l2 + 568)));
namespace\__storeI64($l12 + 16, (namespace\__loadI64($l2 + 560)));
namespace\__storeI64($l12 + 8, (namespace\__loadI64($l2 + 552)));
namespace\__storeI64($l12, (namespace\__loadI64($l2 + 544)));
namespace\__storeI64($l8 + 24, (namespace\__loadI64($l2 + 600)));
namespace\__storeI64($l8 + 16, (namespace\__loadI64($l2 + 592)));
namespace\__storeI64($l8 + 8, (namespace\__loadI64($l2 + 584)));
namespace\__storeI64($l8, (namespace\__loadI64($l2 + 576)));
namespace\__storeI64($l10 + 24, (namespace\__loadI64($l2 + 632)));
namespace\__storeI64($l10 + 16, (namespace\__loadI64($l2 + 624)));
namespace\__storeI64($l10 + 8, (namespace\__loadI64($l2 + 616)));
namespace\__storeI64($l10, (namespace\__loadI64($l2 + 608)));
$l9 = ($l11 + 5104) & 0xFFFFFFFF;
$l16 = 11;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l16 = (\is_int($v64 = $l16 + -1) ? $v64 : namespace\__add64($l16, -1));
if ((($l16 === 0))) { goto B270; }
$l6 = (namespace\__loadI328U($l9));
$l9 = ($l9 + 32) & 0xFFFFFFFF;
if ((($l6 === 0))) { continue 1; }
goto B269;
}
B270:
if (((namespace\__loadI328U($l2 + 784)))) { goto B269; }
if (((namespace\__loadI328U($l2 + 800)))) { goto B269; }
if ((((namespace\__loadI328U($l2 + 902)) !== 2))) { goto B269; }
if (((namespace\__loadI328U($l2 + 903)))) { goto B269; }
if ((((namespace\__loadI328U($l2 + 905)) !== 2))) { goto B269; }
if (((namespace\__loadI328U($l2 + 906)))) { goto B269; }
if (((namespace\__loadI328U($l2 + 907)))) { goto B269; }
if (((namespace\__loadI328U($l2 + 908)))) { goto B269; }
if ((((namespace\__loadI328U($l2 + 909)) !== 1))) { continue 1; }
B269:
break;
}
namespace\__storeI328($l11 + 5092, 0);
goto B161;
B162:
namespace\__storeI328($l11 + 5092, 1);
F450::run(($l11 + 1824) & 0xFFFFFFFF, $l1);
B161:
$t112 = namespace\__loadI64($l11 + 4104);
$l9 = (namespace\__loadI32($l1 + 88));
if ((!(($l9 ^ \PHP_INT_MIN) < ($t112 ^ \PHP_INT_MIN)))) { goto B321; }
$l9 = ((namespace\__loadI32($l11 + 4096)) + ((($l9 * 96) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l24 = (namespace\__loadF64($l9 + 64));
$l25 = (namespace\__loadF64($l9 + 32));
$l26 = (namespace\__loadF64($l9 + 24));
$l27 = (namespace\__loadF64($l9));
$l28 = (F451::run(($l11 + 1824) & 0xFFFFFFFF));
$t121 = F457::run(($l11 + 1824) & 0xFFFFFFFF);
$l27 = (($l27 < ($l28 * (0.5)))) ? $l27 : (0.0);
F458::run(($l11 + 1824) & 0xFFFFFFFF, $l1, 0, $t121 + $l27);
$t122 = namespace\__loadI32($l11 + 4440);
$l16 = (namespace\__loadI64($l11 + 4448));
F459::run(($l11 + 616) & 0xFFFFFFFF, $l1, $l20, (($l16 === 0)) ? 1299392 : $t122, $l16);
$l28 = (namespace\__loadF64($l1));
$l29 = (namespace\__loadF64($l11 + 632));
$l30 = (namespace\__loadF64($l11 + 616));
$l2 = 1;
$t127 = namespace\__loadI32($l11 + 4440);
$l16 = (namespace\__loadI64($l11 + 4448));
if (((F453::run($l1, $l19, $l20, (($l16 === 0)) ? 1299392 : $t127, $l16)) & 1)) { goto B353; }
$t131 = namespace\__loadI64($l11 + 3392);
$l9 = (namespace\__loadI32($l1 + 84));
if ((!(($l9 ^ \PHP_INT_MIN) < ($t131 ^ \PHP_INT_MIN)))) { goto B320; }
$l2 = (namespace\__loadI328U((((((namespace\__loadI32($l11 + 3384)) + ((($l9 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 3085) & 0xFFFFFFFF)));
B353:
if (((($l2 & 1) === 0))) { goto B369; }
if (((((int)(($l27 > (0.0)))) === 0))) { goto B369; }
$t138 = namespace\f464(($l11 + 1824) & 0xFFFFFFFF);
if (((((int)(($l27 <= $t138))) === 0))) { goto B369; }
$t140 = namespace\__loadF64($l11 + 4968);
namespace\__storeF64($l11 + 4968, $l27 + $t140);
B369:
$l16 = (namespace\__loadI64($l1 + 32));
namespace\__storeI64($l1 + 32, 0);
$l17 = (namespace\__loadI64($l1 + 40));
namespace\__storeI64($l1 + 40, 0);
$l14 = (namespace\__loadI64($l1 + 48));
namespace\__storeI64($l1 + 48, 0);
namespace\__zero24($l11 + 592);
namespace\__storeI64($l11 + 568, $l16);
namespace\__storeI64($l11 + 576, $l17);
namespace\__storeI64($l11 + 584, $l14);
F1135::run(($l11 + 288) & 0xFFFFFFFF, ($l11 + 1824) & 0xFFFFFFFF, $l1, $l26, 1);
$t144 = namespace\__loadI32($l1 + 32);
$t145 = namespace\__loadI64($l1 + 40);
$t146 = namespace\__loadI64($l1 + 48);
namespace\f456($t144, $t145, $t146);
namespace\__copy($__bloodpdfEngineM, ($l11 + 24) & 0xFFFFFFFF, ($l11 + 288) & 0xFFFFFFFF, 260);
$l1 = (namespace\__loadI328U($l11 + 5092));
$l6 = (namespace\__loadI328U($l11 + 548));
$l10 = (namespace\__loadI3216U($l11 + 549));
$l8 = (namespace\__loadI328U($l11 + 551));
$l9 = (namespace\f74(($l11 + 592) & 0xFFFFFFFF, 264, 997549367));
namespace\__copy($__bloodpdfEngineM, $l9, ($l11 + 24) & 0xFFFFFFFF, 260);
namespace\__storeI328($l9 + 263, $l8);
namespace\__storeI3216($l9 + 261, $l10);
namespace\__storeI328($l9 + 260, $l6);
namespace\__copy($__bloodpdfEngineM, $l0, ($l11 + 1824) & 0xFFFFFFFF, 3280);
namespace\__storeI328($l0 + 3385, $l21 & 1);
$l9 = $l2 & 1;
namespace\__storeI328($l0 + 3384, $l9);
$l24 = $l25 + $l24;
namespace\__storeF64($l0 + 3344, $l24);
namespace\__storeF64($l0 + 3336, $l27);
namespace\__storeF64($l0 + 3328, $l26);
namespace\__storeI64($l0 + 3280, (namespace\__loadI64($l11 + 592)));
namespace\__storeI64($l0 + 3288, (namespace\__loadI64($l11 + 600)));
namespace\__storeI64($l0 + 3296, (namespace\__loadI64($l11 + 608)));
namespace\__storeI64($l0 + 3304, (namespace\__loadI64($l11 + 568)));
namespace\__storeI64($l0 + 3312, (namespace\__loadI64($l11 + 576)));
namespace\__storeI64($l0 + 3320, (namespace\__loadI64($l11 + 584)));
namespace\__storeF64($l0 + 3376, (namespace\__loadF64($l11 + 624)));
namespace\__storeF64($l0 + 3368, $l29);
namespace\__storeF64($l0 + 3360, $l30 - $l28);
namespace\__storeF64($l0 + 3352, ($l9) ? (($l1 & 1) ? (($l6 & 1) ? (0.0) : $l24) : (0.0)) : (0.0));
$__bloodpdfEngineG0 = ($l11 + 5424) & 0xFFFFFFFF;
return;
B321:
namespace\f48(498774683, 120);
namespace\__trap();
B320:
namespace\f48(498774683, 191);
namespace\__trap();
}
}
