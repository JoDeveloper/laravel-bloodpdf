<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1260 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9, $l10, $l11, $l12, $l13, $l14, $l15, $l16) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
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
$l32 = 0.0;
$l33 = 0.0;
$l34 = 0.0;
$l17 = ($__bloodpdfEngineG0 - 7248) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l17;
if (((($l3 & 1) === 0))) { goto B35; }
if ((((namespace\__loadI32($l0 + 4972)) !== $l2))) { goto B38; }
$l3 = (namespace\__loadI32($l0 + 4984));
if ((($l3 === 4294967295))) { goto B38; }
namespace\__storeI32($l0 + 4972, 4294967295);
$l18 = (namespace\__loadI32($l0 + 4988));
namespace\__storeI32($l0 + 4988, 4294967295);
$l19 = (namespace\__loadI32($l0 + 4980));
namespace\__storeI64($l0 + 4980, -1);
$l20 = 0;
$t7 = namespace\__loadI64($l0 + 2432);
if ((!(($l2 ^ \PHP_INT_MIN) < ($t7 ^ \PHP_INT_MIN)))) { goto B54; }
$l20 = (namespace\__loadI32((((namespace\__loadI32($l0 + 2424)) + (($l2 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)));
B54:
$t11 = namespace\__loadI64($l0 + 736);
$l21 = $l3;
if ((!(($l21 ^ \PHP_INT_MIN) < ($t11 ^ \PHP_INT_MIN)))) { goto B33; }
$t13 = namespace\__loadI32($l0 + 728);
namespace\__copy($__bloodpdfEngineM, ($l17 + 4096) & 0xFFFFFFFF, ($t13 + ((($l3 * 3152) & 0xFFFFFFFF))) & 0xFFFFFFFF, 3152);
F130::run(($l17 + 4096) & 0xFFFFFFFF);
if ((((namespace\__loadI328U($l17 + 7206)) !== 1))) { goto B70; }
if (((((namespace\__loadI328U($l17 + 7155)) & 255) !== 20))) { goto B69; }
B70:
namespace\f888(($l17 + 4096) & 0xFFFFFFFF);
goto B38;
B69:
$t18 = namespace\__loadI32($l17 + 6264);
$l22 = (namespace\__loadI64($l17 + 6272));
F1261::run(($l17 + 176) & 0xFFFFFFFF, $l0, ($l17 + 4096) & 0xFFFFFFFF, (($l22 === 0)) ? 1299584 : $t18, $l22, $l19);
$l22 = (namespace\__loadI64($l17 + 192));
namespace\__storeI64($l17 + 3808, $l22);
$l23 = (namespace\__loadI64($l17 + 184));
namespace\__storeI64($l17 + 3800, $l23);
namespace\__storeI64($l17 + 3792, (namespace\__loadI64($l17 + 176)));
if (((((($l22 < -6917529027641081856)) ? (((($l22 >> 56) & 255)) & 31) : $l23) !== 0))) { goto B93; }
if ((($l22 < 1))) { goto B96; }
namespace\f64(($l17 + 3792) & 0xFFFFFFFF);
B96:
namespace\f888(($l17 + 4096) & 0xFFFFFFFF);
goto B38;
B93:
$l24 = ($l17 + 536) & 0xFFFFFFFF;
$l23 = (namespace\__loadI64($l9 + 8));
$l25 = (F129::run(($l17 + 4096) & 0xFFFFFFFF, $l6));
namespace\f888(($l17 + 4096) & 0xFFFFFFFF);
$l26 = 0;
if (((($l25 & 1) === 0))) { goto B111; }
F1262::run($l24, $l0, $l1, $l9, $l3, $l20, $l6, $l4);
$l26 = 1;
B111:
namespace\__storeI328($l17 + 528, $l26);
F1263::run(($l17 + 456) & 0xFFFFFFFF, $l0, $l1, $l20);
namespace\__storeI328($l17 + 4072, 1);
$t28 = namespace\__loadI64($l0 + 736);
if ((!(($l21 ^ \PHP_INT_MIN) < ($t28 ^ \PHP_INT_MIN)))) { goto B32; }
$t30 = namespace\__loadI64($l0 + 2648);
if ((!(($l19 ^ \PHP_INT_MIN) < ($t30 ^ \PHP_INT_MIN)))) { goto B31; }
$t32 = namespace\__loadI32($l0 + 728);
$t34 = namespace\__loadI32((((namespace\__loadI32($l0 + 2640)) + ((($l19 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 20);
$t35 = namespace\__loadF64($l17 + 456);
$t36 = namespace\__loadF64($l17 + 464);
$t37 = namespace\__loadF64($l17 + 472);
$t38 = namespace\__loadF64($l17 + 480);
F1252::run($l9, $l1, ($l17 + 3792) & 0xFFFFFFFF, ($t32 + ((($l3 * 3152) & 0xFFFFFFFF))) & 0xFFFFFFFF, $l3, $t34, $l4, 0, 0, $t35, $t36, $t37, $t38, ($l17 + 4072) & 0xFFFFFFFF);
if ((($l22 < 1))) { goto B134; }
namespace\f64(($l17 + 3792) & 0xFFFFFFFF);
B134:
$l22 = (namespace\__loadI64($l9 + 8));
if ((((namespace\__loadI64($l9 + 16)) === 0))) { goto B143; }
$l3 = (namespace\__loadI32($l9));
goto B142;
B143:
if ((!(($l23 ^ \PHP_INT_MIN) < ($l22 ^ \PHP_INT_MIN)))) { goto B141; }
$l3 = (namespace\__loadI32($l9));
namespace\__store24($l17 + 216, 0, $l22, $l3);
F1248::run(($l17 + 216) & 0xFFFFFFFF, $l22, $l22, 262227343);
$l3 = (namespace\__loadI32($l17 + 216));
$l21 = (namespace\__loadI64($l17 + 224));
namespace\__store24($l9, (namespace\__loadI64($l17 + 232)), $l21, $l3);
B142:
$l21 = (\is_int($v64 = $l22 - $l23) ? $v64 : namespace\__sub64($l22, $l23));
$l22 = ((($l22 ^ \PHP_INT_MIN) < ($l21 ^ \PHP_INT_MIN))) ? 0 : $l21;
$l3 = ((((namespace\__mul32((($l23 & 0xFFFFFFFF)), 352)) + $l3) & 0xFFFFFFFF) + 336) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l22 === 0))) { goto B141; }
namespace\__storeI32($l3, $l18);
$l22 = (\is_int($v64 = $l22 + -1) ? $v64 : namespace\__add64($l22, -1));
$l3 = ($l3 + 352) & 0xFFFFFFFF;
continue 1;
}
B141:
if (((($l25 & 1) === 0))) { goto B38; }
namespace\__copy($__bloodpdfEngineM, ($l17 + 216) & 0xFFFFFFFF, $l24, 240);
F1264::run($l9, $l24);
namespace\f64(($l17 + 288) & 0xFFFFFFFF);
B38:
F916::run(($l17 + 160) & 0xFFFFFFFF, $l0, $l2);
$l22 = (namespace\__loadI64($l17 + 160));
if (((($l22 & 255) === 1))) { goto B34; }
goto B27;
B35:
F917::run(($l17 + 200) & 0xFFFFFFFF, $l0, $l2);
$l22 = (namespace\__loadI64($l17 + 200));
if (((($l22 & 255) !== 1))) { goto B27; }
F1265::run($l0, $l2);
B34:
$l23 = (($l22 >> 32) & 4294967295);
$l19 = ($l23 & 0xFFFFFFFF);
$l20 = 0;
$t55 = namespace\__loadI64($l0 + 2432);
$l27 = $l2;
if ((!(($l27 ^ \PHP_INT_MIN) < ($t55 ^ \PHP_INT_MIN)))) { goto B206; }
$l20 = (namespace\__loadI32((((namespace\__loadI32($l0 + 2424)) + (($l2 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)));
B206:
namespace\__fill($__bloodpdfEngineM, ($l17 + 216) & 0xFFFFFFFF, 0, 160);
namespace\__zero24($l17 + 3800);
namespace\__storeI64($l17 + 3792, 0);
if (((F1266::run($l0, $l19, $l2, $l4)) & 1)) { goto B27; }
$t61 = namespace\__loadI64($l0 + 736);
if ((!(($l23 ^ \PHP_INT_MIN) < ($t61 ^ \PHP_INT_MIN)))) { goto B30; }
$t63 = namespace\__loadI32($l0 + 728);
namespace\__copy($__bloodpdfEngineM, ($l17 + 528) & 0xFFFFFFFF, ($t63 + ((($l19 * 3152) & 0xFFFFFFFF))) & 0xFFFFFFFF, 3152);
F130::run(($l17 + 528) & 0xFFFFFFFF);
namespace\__copy($__bloodpdfEngineM, ($l17 + 4096) & 0xFFFFFFFF, ($l17 + 528) & 0xFFFFFFFF, 3152);
if ((((namespace\__loadI328U($l17 + 7206)) !== 1))) { goto B231; }
$l25 = (namespace\__loadI328U($l17 + 7155));
if ((($l25 !== 20))) { goto B230; }
B231:
namespace\f888(($l17 + 4096) & 0xFFFFFFFF);
goto B27;
B230:
$l28 = ($l17 + 504) & 0xFFFFFFFF;
$l29 = ($l17 + 472) & 0xFFFFFFFF;
$l22 = -1;
$l24 = (F1267::run(($l17 + 4096) & 0xFFFFFFFF));
$l30 = (F1268::run(($l17 + 4096) & 0xFFFFFFFF));
$l21 = (namespace\__loadI64($l17 + 6272));
$l26 = (namespace\__loadI32($l17 + 6264));
$l3 = $l26;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l22 = (\is_int($v64 = $l22 + 1) ? $v64 : namespace\__add64($l22, 1));
if ((($l21 === $l22))) { goto B255; }
$l18 = (namespace\__loadI328U($l3));
$l3 = ($l3 + 112) & 0xFFFFFFFF;
if ((($l18 !== 15))) { continue 1; }
break;
}
if (((((F1269::run($l25)) & 1) === 0))) { goto B255; }
namespace\__storeI328($l17 + 528, 1);
F1270::run($l0, $l1, $l9, ($l17 + 4096) & 0xFFFFFFFF, $l19, $l20, $l2, $l6, $l4, ($l17 + 528) & 0xFFFFFFFF);
namespace\f888(($l17 + 4096) & 0xFFFFFFFF);
goto B27;
B255:
F1261::run(($l17 + 136) & 0xFFFFFFFF, $l0, ($l17 + 4096) & 0xFFFFFFFF, (($l21 === 0)) ? 1299584 : $l26, $l21, $l2);
$l22 = (namespace\__loadI64($l17 + 152));
namespace\__storeI64($l17 + 4088, $l22);
$l21 = (namespace\__loadI64($l17 + 144));
namespace\__storeI64($l17 + 4080, $l21);
namespace\__storeI64($l17 + 4072, (namespace\__loadI64($l17 + 136)));
$l3 = (namespace\__loadI328U($l17 + 7207));
if (($l3)) { goto B285; }
$l31 = ((($l22 >> 56) & 255)) & 31;
goto B28;
B285:
$l31 = ((($l22 >> 56) & 255)) & 31;
if ((($l24 ^ 4294967295) & ((int)((((($l22 < -6917529027641081856)) ? $l31 : $l21) === 0))))) { goto B28; }
$t83 = namespace\__loadI32($l9);
$l22 = (namespace\__loadI64($l9 + 8));
if (((F1237::run((($l22 === 0)) ? 1299584 : $t83, $l22)) & 1)) { goto B297; }
F1271::run(($l17 + 216) & 0xFFFFFFFF, $l0, $l1, $l19, $l2, ($l17 + 4072) & 0xFFFFFFFF, $l4, $l6, $l7);
if ((((namespace\__loadI64($l17 + 4088)) < 1))) { goto B305; }
namespace\f64(($l17 + 4072) & 0xFFFFFFFF);
B305:
namespace\__copy($__bloodpdfEngineM, ($l17 + 528) & 0xFFFFFFFF, ($l17 + 216) & 0xFFFFFFFF, 112);
namespace\__fill($__bloodpdfEngineM, ($l17 + 216) & 0xFFFFFFFF, 0, 112);
$t89 = namespace\__loadI64($l0 + 736);
if (((($l20 ^ \PHP_INT_MIN) < ($t89 ^ \PHP_INT_MIN)))) { goto B296; }
namespace\f48(197957450, 155);
namespace\__trap();
B297:
$t91 = namespace\__loadI64($l0 + 736);
if ((!(($l20 ^ \PHP_INT_MIN) < ($t91 ^ \PHP_INT_MIN)))) { goto B29; }
$l0 = ((namespace\__loadI32($l0 + 728)) + ((($l20 * 3152) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t94 = namespace\__loadI32($l0 + 1976);
$t95 = namespace\__loadI64((($l0 + 1984) & 0xFFFFFFFF));
$t96 = namespace\__loadI3216U($l0 + 3036);
$t97 = namespace\__loadI328U($l0 + 3073);
$l18 = (F1239::run($l1, $t94, $t95, $t96, $t97, 100.0));
$l1 = (namespace\__loadI328U($l17 + 7208));
namespace\f888(($l17 + 4096) & 0xFFFFFFFF);
namespace\__storeI64($l29 + 16, (namespace\__loadI64($l4 + 16)));
namespace\__storeI64($l29 + 8, (namespace\__loadI64($l4 + 8)));
namespace\__storeI64($l29, (namespace\__loadI64($l4)));
$l22 = (namespace\__loadI64($l17 + 488));
if ((($l22 > 0))) { goto B340; }
if ((($l22 !== -5764607523034234880))) { goto B339; }
B340:
namespace\f115($l29);
B339:
namespace\__storeI64($l28 + 16, (namespace\__loadI64($l17 + 4088)));
namespace\__storeI64($l28 + 8, (namespace\__loadI64($l17 + 4080)));
namespace\__storeI64($l28, (namespace\__loadI64($l17 + 4072)));
namespace\__storeI32($l17 + 496, $l19);
namespace\__storeI328($l17 + 469, $l1);
namespace\__storeI328($l17 + 468, $l3);
namespace\__storeI32($l17 + 464, $l2);
namespace\__storeI328($l17 + 456, 9);
F1272::run(($l17 + 528) & 0xFFFFFFFF, $l0);
F1257::run($l9, ($l17 + 456) & 0xFFFFFFFF, ($l17 + 528) & 0xFFFFFFFF, $l18, 0.0, 0.0, 0.0, 0.0, $l4);
goto B27;
B296:
$t109 = namespace\__loadI328U($l17 + 7208);
$t111 = namespace\__loadI328U((((namespace\__loadI32($l0 + 728)) + ((($l20 * 3152) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 3128);
$t112 = namespace\__loadF64($l8);
F1001::run($l0, ($l17 + 528) & 0xFFFFFFFF, ((($l17 + 216) & 0xFFFFFFFF) + 112) & 0xFFFFFFFF, $l3, $t109, $l5, $l6, -1.0, $t111, $t112, $l11, $l10);
namespace\f888(($l17 + 4096) & 0xFFFFFFFF);
goto B27;
B33:
namespace\f48(131113671, 1);
namespace\__trap();
B32:
namespace\f48(131113671, 69);
namespace\__trap();
B31:
namespace\f48(131113671, 77);
namespace\__trap();
B30:
namespace\f48(197957450, 11);
namespace\__trap();
B29:
namespace\f48(197957450, 106);
namespace\__trap();
B28:
$l22 = (($l22 < -6917529027641081856)) ? $l31 : $l21;
if (((((F1269::run($l25)) & 1) === 0))) { goto B390; }
if ((($l22 === 0))) { goto B389; }
if ((($l25 > 7))) { goto B389; }
if ((((((1 << ($l25 & 31)) & 0xFFFFFFFF) & 168) === 0))) { goto B389; }
namespace\f888(($l17 + 4096) & 0xFFFFFFFF);
F1273::run(($l17 + 528) & 0xFFFFFFFF, $l0, $l1, $l19, $l2, ($l17 + 4072) & 0xFFFFFFFF, $l4, $l6, $l7, 1, 0);
if ((((namespace\__loadI64($l17 + 4088)) < 1))) { goto B402; }
namespace\f64(($l17 + 4072) & 0xFFFFFFFF);
B402:
F1274::run($l0, $l1, $l9, ($l17 + 528) & 0xFFFFFFFF, $l19, $l20, $l4);
goto B27;
B390:
if ((($l22 === 0))) { goto B411; }
if (((((F1275::run($l25)) & 1) === 0))) { goto B411; }
if (((F1267::run(($l17 + 4096) & 0xFFFFFFFF)) & 1)) { goto B417; }
if (((F129::run(($l17 + 4096) & 0xFFFFFFFF, 1000.0)) & 1)) { goto B417; }
if (((namespace\__loadI328U($l17 + 5584)) & 255)) { goto B417; }
if (((namespace\__loadI328U($l17 + 5608)) & 255)) { goto B417; }
if ((((namespace\__loadI328U($l17 + 5728)) === 0))) { goto B430; }
if ((((namespace\f245(($l17 + 5712) & 0xFFFFFFFF, 1000.0)) != (0.0)))) { goto B417; }
B430:
if ((((namespace\__loadI328U($l17 + 5776)) === 0))) { goto B411; }
if ((((namespace\f245(($l17 + 5760) & 0xFFFFFFFF, 1000.0)) == (0.0)))) { goto B411; }
B417:
namespace\f888(($l17 + 4096) & 0xFFFFFFFF);
$t139 = namespace\__loadI32($l11);
$l22 = (namespace\__loadI64($l11 + 8));
F1276::run($l0, $l1, $l9, $l5, $l8, $l6, $l20, (($l22 === 0)) ? 1299584 : $t139, $l22, $l10, $l14, $l13, $l15);
F1273::run(($l17 + 3848) & 0xFFFFFFFF, $l0, $l1, $l19, $l2, ($l17 + 4072) & 0xFFFFFFFF, $l4, $l6, $l7, 0, 1);
if ((((namespace\__loadI64($l17 + 4088)) < 1))) { goto B451; }
namespace\f64(($l17 + 4072) & 0xFFFFFFFF);
B451:
$t143 = namespace\__loadI32($l17 + 3936);
F537::run(($l17 + 528) & 0xFFFFFFFF, $t143, ($l0 + 3024) & 0xFFFFFFFF);
$t144 = namespace\__loadI64($l0 + 736);
if ((!(($l20 ^ \PHP_INT_MIN) < ($t144 ^ \PHP_INT_MIN)))) { goto B459; }
if ((((namespace\__loadI328U((((namespace\__loadI32($l0 + 728)) + ((($l20 * 3152) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 3128)) === 0))) { goto B464; }
$t149 = namespace\__loadF64($l17 + 536);
$t150 = namespace\__loadF64($l17 + 3864);
$l6 = (($l5 + $l6) - $t149) - $t150;
goto B463;
B464:
$t151 = namespace\__loadF64($l17 + 552);
$l6 = $l5 + $t151;
B463:
$t152 = namespace\__loadF64($l17 + 528);
F1277::run(($l17 + 120) & 0xFFFFFFFF, $t152);
$l5 = (namespace\__loadF64($l17 + 128));
$l7 = (namespace\__loadF64($l17 + 120));
$t155 = namespace\__loadF64($l17 + 544);
F1277::run(($l17 + 104) & 0xFFFFFFFF, $t155);
$l32 = (namespace\__loadF64($l17 + 112));
$l33 = (namespace\__loadF64($l17 + 104));
if ((((namespace\__loadI328U($l14)) !== 1))) { goto B490; }
$t160 = namespace\__loadF64($l13);
$t161 = namespace\__loadF64($l13 + 8);
F1278::run(($l17 + 72) & 0xFFFFFFFF, $t160, $t161, $l7, $l5);
$t162 = namespace\__loadF64($l17 + 72);
$t163 = namespace\__loadF64($l17 + 80);
$l5 = $t162 + $t163;
goto B489;
B490:
if (($l16 & 1)) { goto B503; }
if (((((namespace\__loadI328U($l15)) & 1) === 0))) { goto B502; }
B503:
$l5 = $l7 + $l5;
goto B489;
B502:
$t167 = namespace\__loadF64($l12);
$t168 = namespace\__loadF64($l12 + 8);
F1278::run(($l17 + 88) & 0xFFFFFFFF, $t167, $t168, $l7, $l5);
$l5 = (namespace\__loadF64($l17 + 88));
namespace\__storeF64($l12 + 8, (namespace\__loadF64($l17 + 96)));
namespace\__storeF64($l12, $l5);
$l5 = 0.0;
B489:
$t171 = namespace\__loadF64($l17 + 3848);
$t172 = namespace\__loadF64($l8);
$t173 = $l6 - $t171;
$l6 = $l5 + $t172;
$t174 = namespace\__loadF64($l17 + 3856);
F580::run($l0, ($l17 + 3848) & 0xFFFFFFFF, $t173, $l6 - $t174);
namespace\__storeF64($l13 + 8, $l32);
namespace\__storeF64($l13, $l33);
namespace\__storeI328($l14, 1);
namespace\__storeI328($l15, 1);
$t175 = namespace\__loadF64($l17 + 3872);
namespace\__storeF64($l8, $l6 + $t175);
namespace\f145($l10, ($l17 + 3848) & 0xFFFFFFFF);
goto B27;
B459:
namespace\f48(197957450, 388);
namespace\__trap();
B411:
namespace\f888(($l17 + 4096) & 0xFFFFFFFF);
$l22 = (namespace\__loadI64($l17 + 4088));
$t177 = namespace\__loadI64($l17 + 4080);
if (((((($l22 < -6917529027641081856)) ? (((($l22 >> 56) & 255)) & 31) : $t177) === 0))) { goto B546; }
$t179 = namespace\__loadI32($l11);
$l22 = (namespace\__loadI64($l11 + 8));
$l3 = (($l22 === 0)) ? 1299584 : $t179;
F1276::run($l0, $l1, $l9, $l5, $l8, $l6, $l20, $l3, $l22, $l10, $l14, $l13, $l15);
if ((((namespace\__loadI328U($l14)) === 0))) { goto B557; }
namespace\__storeI328($l14, 0);
$l7 = (namespace\__loadF64($l13));
namespace\__storeI64($l13, 0);
$l32 = (namespace\__loadF64($l13 + 8));
namespace\__storeI64($l13 + 8, 0);
$t185 = namespace\__loadF64($l8);
namespace\__storeF64($l8, ($l7 + $l32) + $t185);
B557:
namespace\__zero24($l17 + 3824);
$t186 = namespace\__loadI64($l0 + 736);
if ((!(($l23 ^ \PHP_INT_MIN) < ($t186 ^ \PHP_INT_MIN)))) { goto B545; }
$t188 = namespace\__loadI64($l0 + 2648);
if ((!(($l27 ^ \PHP_INT_MIN) < ($t188 ^ \PHP_INT_MIN)))) { goto B544; }
$t190 = namespace\__loadI32($l0 + 728);
$t192 = namespace\__loadI32((((namespace\__loadI32($l0 + 2640)) + ((($l2 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 20);
F1279::run(($l17 + 3824) & 0xFFFFFFFF, $l1, ($l17 + 4072) & 0xFFFFFFFF, ($t190 + ((($l19 * 3152) & 0xFFFFFFFF))) & 0xFFFFFFFF, $l19, $t192, $l4);
if ((((namespace\__loadI64($l17 + 4088)) < 1))) { goto B584; }
namespace\f64(($l17 + 4072) & 0xFFFFFFFF);
B584:
$l7 = (namespace\__loadF64($l8));
F1280::run(($l17 + 3792) & 0xFFFFFFFF, $l0, $l1, ($l17 + 3824) & 0xFFFFFFFF, $l5, $l7, $l6, $l19, $l3, $l22);
$l6 = (namespace\__loadF64($l17 + 3816));
$l21 = (namespace\__loadI64($l17 + 3808));
$l23 = (namespace\__loadI64($l17 + 3800));
$l22 = $l23;
$l3 = (namespace\__loadI32($l17 + 3792));
$l0 = $l3;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l22 === 0))) { goto B542; }
namespace\__copy($__bloodpdfEngineM, ($l17 + 528) & 0xFFFFFFFF, $l0, 112);
namespace\f145($l10, ($l17 + 528) & 0xFFFFFFFF);
$l22 = (\is_int($v64 = $l22 + -1) ? $v64 : namespace\__add64($l22, -1));
$l0 = ($l0 + 112) & 0xFFFFFFFF;
continue 1;
}
B546:
if ((($l22 < 1))) { goto B614; }
namespace\f64(($l17 + 4072) & 0xFFFFFFFF);
B614:
if (((($l24 & 1) === 0))) { goto B27; }
$t203 = namespace\__loadI32($l11);
$l22 = (namespace\__loadI64($l11 + 8));
F1276::run($l0, $l1, $l9, $l5, $l8, $l6, $l20, (($l22 === 0)) ? 1299584 : $t203, $l22, $l10, $l14, $l13, $l15);
F1281::run(($l17 + 3680) & 0xFFFFFFFF, $l0, $l1, $l19, $l6, $l7, 1);
$t205 = namespace\__loadI32($l17 + 3768);
F537::run(($l17 + 528) & 0xFFFFFFFF, $t205, ($l0 + 3024) & 0xFFFFFFFF);
$t206 = namespace\__loadI64($l0 + 736);
if ((!(($l20 ^ \PHP_INT_MIN) < ($t206 ^ \PHP_INT_MIN)))) { goto B543; }
if ((((namespace\__loadI328U((((namespace\__loadI32($l0 + 728)) + ((($l20 * 3152) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 3128)) === 0))) { goto B632; }
$t211 = namespace\__loadF64($l17 + 536);
$t212 = namespace\__loadF64($l17 + 3696);
$l6 = (($l5 + $l6) - $t211) - $t212;
goto B631;
B632:
$t213 = namespace\__loadF64($l17 + 552);
$l6 = $l5 + $t213;
B631:
$t214 = namespace\__loadF64($l17 + 528);
F1277::run(($l17 + 56) & 0xFFFFFFFF, $t214);
$l5 = (namespace\__loadF64($l17 + 64));
$l7 = (namespace\__loadF64($l17 + 56));
$t217 = namespace\__loadF64($l17 + 544);
F1277::run(($l17 + 40) & 0xFFFFFFFF, $t217);
$l32 = (namespace\__loadF64($l17 + 48));
$l33 = (namespace\__loadF64($l17 + 40));
if ((((namespace\__loadI328U($l14)) !== 1))) { goto B658; }
$t222 = namespace\__loadF64($l13);
$t223 = namespace\__loadF64($l13 + 8);
F1278::run(($l17 + 8) & 0xFFFFFFFF, $t222, $t223, $l7, $l5);
$t224 = namespace\__loadF64($l17 + 8);
$t225 = namespace\__loadF64($l17 + 16);
$l5 = $t224 + $t225;
goto B657;
B658:
if (($l16 & 1)) { goto B671; }
if (((((namespace\__loadI328U($l15)) & 1) === 0))) { goto B670; }
B671:
$l5 = $l7 + $l5;
goto B657;
B670:
$t229 = namespace\__loadF64($l12);
$t230 = namespace\__loadF64($l12 + 8);
F1278::run(($l17 + 24) & 0xFFFFFFFF, $t229, $t230, $l7, $l5);
$l5 = (namespace\__loadF64($l17 + 24));
namespace\__storeF64($l12 + 8, (namespace\__loadF64($l17 + 32)));
namespace\__storeF64($l12, $l5);
$l5 = 0.0;
B657:
$t233 = namespace\__loadF64($l17 + 3680);
$t234 = namespace\__loadF64($l8);
$t235 = $l6 - $t233;
$l6 = $l5 + $t234;
$t236 = namespace\__loadF64($l17 + 3688);
F580::run($l0, ($l17 + 3680) & 0xFFFFFFFF, $t235, $l6 - $t236);
namespace\__storeF64($l13 + 8, $l32);
namespace\__storeF64($l13, $l33);
namespace\__storeI328($l14, 1);
namespace\__storeI328($l15, 1);
$t237 = namespace\__loadF64($l17 + 3704);
namespace\__storeF64($l8, $l6 + $t237);
namespace\f145($l10, ($l17 + 3680) & 0xFFFFFFFF);
goto B27;
B545:
namespace\f48(197957450, 523);
namespace\__trap();
B544:
namespace\f48(197957450, 531);
namespace\__trap();
B543:
namespace\f48(197957450, 597);
namespace\__trap();
B542:
$l22 = (namespace\__loadI64(0 + 1299352));
$l27 = $l22 & 4294967295;
namespace\__storeI64(0 + 1299352, ((($l27 === 4294967295)) ? 4294967295 : ((\is_int($v64 = $l27 + 1) ? $v64 : namespace\__add64($l27, 1)))) | ($l22 & -4294967296));
namespace\f150($l3, ($l3) ? ((($l21 === 0)) ? $l23 : 0) : $l23, $l21);
namespace\__storeF64($l8, $l7 + $l6);
namespace\__storeI6432(0 + 1299352, $l22);
namespace\__storeI328($l15, 1);
goto B27;
B389:
namespace\f888(($l17 + 4096) & 0xFFFFFFFF);
$l22 = (namespace\__loadI64($l17 + 4088));
$t240 = namespace\__loadI64($l17 + 4080);
$l21 = (($l22 < -6917529027641081856)) ? (((($l22 >> 56) & 255)) & 31) : $t240;
if (($l30 & ((int)(($l21 !== 0))))) { goto B727; }
if (((((int)(($l21 === 0))) === 0))) { goto B726; }
if ((($l22 < 1))) { goto B736; }
namespace\f64(($l17 + 4072) & 0xFFFFFFFF);
B736:
if (((($l24 & 1) === 0))) { goto B27; }
F1281::run(($l17 + 3960) & 0xFFFFFFFF, $l0, $l1, $l19, $l6, $l7, 0);
$t245 = namespace\__loadI32($l17 + 4048);
F537::run(($l17 + 528) & 0xFFFFFFFF, $t245, ($l0 + 3024) & 0xFFFFFFFF);
$t246 = namespace\__loadI64($l0 + 736);
if ((!(($l23 ^ \PHP_INT_MIN) < ($t246 ^ \PHP_INT_MIN)))) { goto B22; }
$l6 = (namespace\__loadF64($l17 + 544));
$l5 = (namespace\__loadF64($l17 + 528));
$l7 = (namespace\__loadF64($l17 + 3984));
$l32 = (namespace\__loadF64($l17 + 536));
$l33 = (namespace\__loadF64($l17 + 552));
$l34 = (namespace\__loadF64($l17 + 3976));
$l0 = ((namespace\__loadI32($l0 + 728)) + ((($l19 * 3152) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t255 = namespace\__loadI32($l0 + 1976);
$t256 = namespace\__loadI64((($l0 + 1984) & 0xFFFFFFFF));
$t257 = namespace\__loadI3216U($l0 + 3036);
$t258 = namespace\__loadI328U($l0 + 3073);
$l3 = (F1239::run($l1, $t255, $t256, $t257, $t258, 100.0));
$l2 = (F1282::run(($l17 + 3960) & 0xFFFFFFFF));
$l6 = $l6 + ($l7 + $l5);
namespace\__storeF64($l17 + 472, $l6);
namespace\__storeI328($l17 + 456, 8);
namespace\__storeI32($l17 + 464, $l2);
F1272::run(($l17 + 528) & 0xFFFFFFFF, $l0);
F1257::run($l9, ($l17 + 456) & 0xFFFFFFFF, ($l17 + 528) & 0xFFFFFFFF, $l3, $l32 + ($l34 + $l33), $l6, 0.0, $l6, $l4);
goto B27;
B727:
F1262::run(($l17 + 528) & 0xFFFFFFFF, $l0, $l1, $l9, $l19, $l20, $l6, $l4);
$t261 = namespace\__loadI64($l0 + 736);
if ((!(($l23 ^ \PHP_INT_MIN) < ($t261 ^ \PHP_INT_MIN)))) { goto B26; }
$t263 = namespace\__loadI64($l0 + 2648);
if ((!(($l27 ^ \PHP_INT_MIN) < ($t263 ^ \PHP_INT_MIN)))) { goto B25; }
$t265 = namespace\__loadI32($l0 + 728);
$t267 = namespace\__loadI32((((namespace\__loadI32($l0 + 2640)) + ((($l2 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 20);
F1283::run($l9, $l1, ($l17 + 4072) & 0xFFFFFFFF, ($t265 + ((($l19 * 3152) & 0xFFFFFFFF))) & 0xFFFFFFFF, $l19, $t267, $l4, 0);
if ((((namespace\__loadI64($l17 + 4088)) < 1))) { goto B790; }
namespace\f64(($l17 + 4072) & 0xFFFFFFFF);
B790:
F1264::run($l9, ($l17 + 528) & 0xFFFFFFFF);
namespace\f64(($l17 + 600) & 0xFFFFFFFF);
goto B27;
B726:
$t270 = namespace\__loadI64($l0 + 736);
if ((!(($l23 ^ \PHP_INT_MIN) < ($t270 ^ \PHP_INT_MIN)))) { goto B24; }
$t272 = namespace\__loadI64($l0 + 2648);
if ((!(($l27 ^ \PHP_INT_MIN) < ($t272 ^ \PHP_INT_MIN)))) { goto B23; }
$t274 = namespace\__loadI32($l0 + 728);
$t276 = namespace\__loadI32((((namespace\__loadI32($l0 + 2640)) + ((($l2 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 20);
F1283::run($l9, $l1, ($l17 + 4072) & 0xFFFFFFFF, ($t274 + ((($l19 * 3152) & 0xFFFFFFFF))) & 0xFFFFFFFF, $l19, $t276, $l4, $l30);
if ((((namespace\__loadI64($l17 + 4088)) < 1))) { goto B27; }
namespace\f64(($l17 + 4072) & 0xFFFFFFFF);
B27:
$__bloodpdfEngineG0 = ($l17 + 7248) & 0xFFFFFFFF;
return;
B26:
namespace\f48(197957450, 231);
namespace\__trap();
B25:
namespace\f48(197957450, 239);
namespace\__trap();
B24:
namespace\f48(197957450, 259);
namespace\__trap();
B23:
namespace\f48(197957450, 267);
namespace\__trap();
B22:
namespace\f48(197957450, 312);
namespace\__trap();
}
}
