<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1193 {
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
$l17 = ($__bloodpdfEngineG0 - 7264) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l17;
if (((($l3 & 1) === 0))) { goto B35; }
if ((((namespace\__loadI32($l0 + 3640)) !== $l2))) { goto B38; }
$l3 = (namespace\__loadI32($l0 + 3652));
if ((($l3 === 4294967295))) { goto B38; }
namespace\__storeI32($l0 + 3640, 4294967295);
$l18 = (namespace\__loadI32($l0 + 3656));
namespace\__storeI32($l0 + 3656, 4294967295);
$l19 = (namespace\__loadI32($l0 + 3648));
namespace\__storeI64($l0 + 3648, -1);
$l20 = 0;
$t7 = namespace\__loadI64($l0 + 1424);
if ((!(($l2 ^ \PHP_INT_MIN) < ($t7 ^ \PHP_INT_MIN)))) { goto B54; }
$l20 = (namespace\__loadI32((((namespace\__loadI32($l0 + 1416)) + (($l2 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)));
B54:
$t11 = namespace\__loadI64($l0 + 264);
$l21 = $l3;
if ((!(($l21 ^ \PHP_INT_MIN) < ($t11 ^ \PHP_INT_MIN)))) { goto B33; }
$t13 = namespace\__loadI32($l0 + 256);
namespace\__copy($__bloodpdfEngineM, ($l17 + 4136) & 0xFFFFFFFF, ($t13 + ((($l3 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF, 3128);
F136::run(($l17 + 4136) & 0xFFFFFFFF);
if ((((namespace\__loadI328U($l17 + 7222)) !== 1))) { goto B70; }
if (((((namespace\__loadI328U($l17 + 7171)) & 255) !== 20))) { goto B69; }
B70:
namespace\f860(($l17 + 4136) & 0xFFFFFFFF);
goto B38;
B69:
$t18 = namespace\__loadI32($l17 + 6280);
$l22 = (namespace\__loadI64($l17 + 6288));
F1194::run(($l17 + 176) & 0xFFFFFFFF, $l0, ($l17 + 4136) & 0xFFFFFFFF, (($l22 === 0)) ? 1299072 : $t18, $l22, $l19);
$l22 = (namespace\__loadI64($l17 + 192));
namespace\__storeI64($l17 + 4128, $l22);
$l23 = (namespace\__loadI64($l17 + 184));
namespace\__storeI64($l17 + 4120, $l23);
namespace\__storeI64($l17 + 4112, (namespace\__loadI64($l17 + 176)));
if (((((($l22 < -6917529027641081856)) ? (((($l22 >> 56) & 255)) & 31) : $l23) !== 0))) { goto B93; }
if ((($l22 < 1))) { goto B96; }
namespace\f64(($l17 + 4112) & 0xFFFFFFFF);
B96:
namespace\f860(($l17 + 4136) & 0xFFFFFFFF);
goto B38;
B93:
$l24 = ($l17 + 472) & 0xFFFFFFFF;
$l23 = (namespace\__loadI64($l9 + 8));
$l25 = (F135::run(($l17 + 4136) & 0xFFFFFFFF, $l6));
namespace\f860(($l17 + 4136) & 0xFFFFFFFF);
$l26 = 0;
if (((($l25 & 1) === 0))) { goto B111; }
F1195::run($l24, $l0, $l1, $l9, $l3, $l20, $l6, $l4);
$l26 = 1;
B111:
namespace\__storeI328($l17 + 464, $l26);
F1196::run(($l17 + 3696) & 0xFFFFFFFF, $l0, $l1, $l20);
namespace\__storeI328($l17 + 463, 1);
$t28 = namespace\__loadI64($l0 + 264);
if ((!(($l21 ^ \PHP_INT_MIN) < ($t28 ^ \PHP_INT_MIN)))) { goto B32; }
$t30 = namespace\__loadI64($l0 + 1624);
if ((!(($l19 ^ \PHP_INT_MIN) < ($t30 ^ \PHP_INT_MIN)))) { goto B31; }
$t32 = namespace\__loadI32($l0 + 256);
$t34 = namespace\__loadI32((((((namespace\__loadI32($l0 + 1616)) + ((($l19 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 20) & 0xFFFFFFFF));
F1185::run($l9, $l1, ($l17 + 4112) & 0xFFFFFFFF, ($t32 + ((($l3 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF, $l3, $t34, $l4, 0, 0, ($l17 + 3696) & 0xFFFFFFFF, ($l17 + 463) & 0xFFFFFFFF);
if ((($l22 < 1))) { goto B130; }
namespace\f64(($l17 + 4112) & 0xFFFFFFFF);
B130:
$l22 = (namespace\__loadI64($l9 + 8));
if ((((namespace\__loadI64($l9 + 16)) === 0))) { goto B139; }
$l3 = (namespace\__loadI32($l9));
goto B138;
B139:
if ((!(($l23 ^ \PHP_INT_MIN) < ($l22 ^ \PHP_INT_MIN)))) { goto B137; }
$l3 = (namespace\__loadI32($l9));
namespace\__store24($l17 + 216, 0, $l22, $l3);
F1181::run(($l17 + 216) & 0xFFFFFFFF, $l22, $l22, 262227343);
$l3 = (namespace\__loadI32($l17 + 216));
$l21 = (namespace\__loadI64($l17 + 224));
namespace\__store24($l9, (namespace\__loadI64($l17 + 232)), $l21, $l3);
B138:
$l21 = (\is_int($v64 = $l22 - $l23) ? $v64 : namespace\__sub64($l22, $l23));
$l22 = ((($l22 ^ \PHP_INT_MIN) < ($l21 ^ \PHP_INT_MIN))) ? 0 : $l21;
$l3 = ((((namespace\__mul32((($l23 & 0xFFFFFFFF)), 352)) + $l3) & 0xFFFFFFFF) + 336) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l22 === 0))) { goto B137; }
namespace\__storeI32($l3, $l18);
$l22 = (\is_int($v64 = $l22 + -1) ? $v64 : namespace\__add64($l22, -1));
$l3 = ($l3 + 352) & 0xFFFFFFFF;
continue 1;
}
B137:
if (((($l25 & 1) === 0))) { goto B38; }
namespace\__copy($__bloodpdfEngineM, ($l17 + 216) & 0xFFFFFFFF, $l24, 240);
F1197::run($l9, $l24);
namespace\f64(($l17 + 288) & 0xFFFFFFFF);
B38:
F877::run(($l17 + 160) & 0xFFFFFFFF, $l0, $l2);
$l22 = (namespace\__loadI64($l17 + 160));
if (((($l22 & 255) === 1))) { goto B34; }
goto B27;
B35:
F878::run(($l17 + 200) & 0xFFFFFFFF, $l0, $l2);
$l22 = (namespace\__loadI64($l17 + 200));
if (((($l22 & 255) !== 1))) { goto B27; }
F1198::run($l0, $l2);
B34:
$l23 = (($l22 >> 32) & 4294967295);
$l19 = ($l23 & 0xFFFFFFFF);
$l20 = 0;
$t51 = namespace\__loadI64($l0 + 1424);
$l27 = $l2;
if ((!(($l27 ^ \PHP_INT_MIN) < ($t51 ^ \PHP_INT_MIN)))) { goto B202; }
$l20 = (namespace\__loadI32((((namespace\__loadI32($l0 + 1416)) + (($l2 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)));
B202:
namespace\__fill($__bloodpdfEngineM, ($l17 + 3960) & 0xFFFFFFFF, 0, 152);
namespace\__zero24($l17 + 3704);
namespace\__storeI64($l17 + 3696, 0);
if (((F1199::run($l0, $l19, $l2, $l4)) & 1)) { goto B27; }
$t57 = namespace\__loadI64($l0 + 264);
if ((!(($l23 ^ \PHP_INT_MIN) < ($t57 ^ \PHP_INT_MIN)))) { goto B30; }
$t59 = namespace\__loadI32($l0 + 256);
namespace\__copy($__bloodpdfEngineM, ($l17 + 464) & 0xFFFFFFFF, ($t59 + ((($l19 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF, 3128);
F136::run(($l17 + 464) & 0xFFFFFFFF);
namespace\__copy($__bloodpdfEngineM, ($l17 + 4136) & 0xFFFFFFFF, ($l17 + 464) & 0xFFFFFFFF, 3128);
if ((((namespace\__loadI328U($l17 + 7222)) !== 1))) { goto B227; }
$l25 = (namespace\__loadI328U($l17 + 7171));
if ((($l25 !== 20))) { goto B226; }
B227:
namespace\f860(($l17 + 4136) & 0xFFFFFFFF);
goto B27;
B226:
$l28 = ($l17 + 264) & 0xFFFFFFFF;
$l29 = ($l17 + 232) & 0xFFFFFFFF;
$l22 = -1;
$l24 = (F1200::run(($l17 + 4136) & 0xFFFFFFFF));
$l30 = (F1201::run(($l17 + 4136) & 0xFFFFFFFF));
$l21 = (namespace\__loadI64($l17 + 6288));
$l26 = (namespace\__loadI32($l17 + 6280));
$l3 = $l26;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l22 = (\is_int($v64 = $l22 + 1) ? $v64 : namespace\__add64($l22, 1));
if ((($l21 === $l22))) { goto B251; }
$l18 = (namespace\__loadI328U($l3));
$l3 = ($l3 + 112) & 0xFFFFFFFF;
if ((($l18 !== 15))) { continue 1; }
break;
}
if (((((F1202::run($l25)) & 1) === 0))) { goto B251; }
namespace\__storeI328($l17 + 464, 1);
F1203::run($l0, $l1, $l9, ($l17 + 4136) & 0xFFFFFFFF, $l19, $l20, $l2, $l6, $l4, ($l17 + 464) & 0xFFFFFFFF);
namespace\f860(($l17 + 4136) & 0xFFFFFFFF);
goto B27;
B251:
F1194::run(($l17 + 136) & 0xFFFFFFFF, $l0, ($l17 + 4136) & 0xFFFFFFFF, (($l21 === 0)) ? 1299072 : $l26, $l21, $l2);
$l22 = (namespace\__loadI64($l17 + 152));
namespace\__storeI64($l17 + 4128, $l22);
$l21 = (namespace\__loadI64($l17 + 144));
namespace\__storeI64($l17 + 4120, $l21);
namespace\__storeI64($l17 + 4112, (namespace\__loadI64($l17 + 136)));
$l3 = (namespace\__loadI328U($l17 + 7223));
if (($l3)) { goto B281; }
$l31 = ((($l22 >> 56) & 255)) & 31;
goto B28;
B281:
$l31 = ((($l22 >> 56) & 255)) & 31;
if ((($l24 ^ 4294967295) & ((int)((((($l22 < -6917529027641081856)) ? $l31 : $l21) === 0))))) { goto B28; }
$t79 = namespace\__loadI32($l9);
$l22 = (namespace\__loadI64($l9 + 8));
if (((F1170::run((($l22 === 0)) ? 1299072 : $t79, $l22)) & 1)) { goto B293; }
F1204::run(($l17 + 3960) & 0xFFFFFFFF, $l0, $l1, $l19, $l2, ($l17 + 4112) & 0xFFFFFFFF, $l4, $l6, $l7);
if ((((namespace\__loadI64($l17 + 4128)) < 1))) { goto B301; }
namespace\f64(($l17 + 4112) & 0xFFFFFFFF);
B301:
namespace\__copy($__bloodpdfEngineM, ($l17 + 464) & 0xFFFFFFFF, ($l17 + 3960) & 0xFFFFFFFF, 104);
namespace\__fill($__bloodpdfEngineM, ($l17 + 3960) & 0xFFFFFFFF, 0, 104);
$t85 = namespace\__loadI64($l0 + 264);
if (((($l20 ^ \PHP_INT_MIN) < ($t85 ^ \PHP_INT_MIN)))) { goto B292; }
namespace\f48(197957450, 155);
namespace\__trap();
B293:
$t87 = namespace\__loadI64($l0 + 264);
if ((!(($l20 ^ \PHP_INT_MIN) < ($t87 ^ \PHP_INT_MIN)))) { goto B29; }
$l0 = ((namespace\__loadI32($l0 + 256)) + ((($l20 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t90 = namespace\__loadI32($l0 + 1952);
$t91 = namespace\__loadI64((($l0 + 1960) & 0xFFFFFFFF));
$t92 = namespace\__loadI3216U($l0 + 3012);
$t93 = namespace\__loadI328U($l0 + 3049);
$l18 = (F1172::run($l1, $t90, $t91, $t92, $t93, 100.0));
$l1 = (namespace\__loadI328U($l17 + 7224));
namespace\f860(($l17 + 4136) & 0xFFFFFFFF);
namespace\__storeI64($l29 + 16, (namespace\__loadI64($l4 + 16)));
namespace\__storeI64($l29 + 8, (namespace\__loadI64($l4 + 8)));
namespace\__storeI64($l29, (namespace\__loadI64($l4)));
$l22 = (namespace\__loadI64($l17 + 248));
if ((($l22 > 0))) { goto B336; }
if ((($l22 !== -5764607523034234880))) { goto B335; }
B336:
namespace\f73($l29);
B335:
namespace\__storeI64($l28 + 16, (namespace\__loadI64($l17 + 4128)));
namespace\__storeI64($l28 + 8, (namespace\__loadI64($l17 + 4120)));
namespace\__storeI64($l28, (namespace\__loadI64($l17 + 4112)));
namespace\__storeI32($l17 + 256, $l19);
namespace\__storeI328($l17 + 229, $l1);
namespace\__storeI328($l17 + 228, $l3);
namespace\__storeI32($l17 + 224, $l2);
namespace\__storeI328($l17 + 216, 9);
F1205::run(($l17 + 464) & 0xFFFFFFFF, $l0);
F1190::run($l9, ($l17 + 216) & 0xFFFFFFFF, ($l17 + 464) & 0xFFFFFFFF, $l18, 0.0, 0.0, 0.0, 0.0, $l4);
goto B27;
B292:
$t105 = namespace\__loadI328U($l17 + 7224);
$t107 = namespace\__loadI328U((((((namespace\__loadI32($l0 + 256)) + ((($l20 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 3104) & 0xFFFFFFFF));
$t108 = namespace\__loadF64($l8);
F961::run($l0, ($l17 + 464) & 0xFFFFFFFF, ((($l17 + 3960) & 0xFFFFFFFF) + 104) & 0xFFFFFFFF, $l3, $t105, $l5, $l6, -1.0, $t107, $t108, $l11, $l10);
namespace\f860(($l17 + 4136) & 0xFFFFFFFF);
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
if (((((F1202::run($l25)) & 1) === 0))) { goto B386; }
if ((($l22 === 0))) { goto B385; }
if ((($l25 > 7))) { goto B385; }
if ((((((1 << ($l25 & 31)) & 0xFFFFFFFF) & 168) === 0))) { goto B385; }
namespace\f860(($l17 + 4136) & 0xFFFFFFFF);
F1206::run(($l17 + 464) & 0xFFFFFFFF, $l0, $l1, $l19, $l2, ($l17 + 4112) & 0xFFFFFFFF, $l4, $l6, $l7, 1, 0);
if ((((namespace\__loadI64($l17 + 4128)) < 1))) { goto B398; }
namespace\f64(($l17 + 4112) & 0xFFFFFFFF);
B398:
F1207::run($l0, $l1, $l9, ($l17 + 464) & 0xFFFFFFFF, $l19, $l20, $l4);
goto B27;
B386:
if ((($l22 === 0))) { goto B407; }
if (((((F1208::run($l25)) & 1) === 0))) { goto B407; }
if (((F1200::run(($l17 + 4136) & 0xFFFFFFFF)) & 1)) { goto B413; }
if (((F135::run(($l17 + 4136) & 0xFFFFFFFF, 1000.0)) & 1)) { goto B413; }
if (((namespace\__loadI328U($l17 + 5600)) & 255)) { goto B413; }
if (((namespace\__loadI328U($l17 + 5624)) & 255)) { goto B413; }
if ((((namespace\__loadI328U($l17 + 5744)) === 0))) { goto B426; }
if ((((namespace\f253(($l17 + 5728) & 0xFFFFFFFF, 1000.0)) != (0.0)))) { goto B413; }
B426:
if ((((namespace\__loadI328U($l17 + 5792)) === 0))) { goto B407; }
if ((((namespace\f253(($l17 + 5776) & 0xFFFFFFFF, 1000.0)) == (0.0)))) { goto B407; }
B413:
namespace\f860(($l17 + 4136) & 0xFFFFFFFF);
$t135 = namespace\__loadI32($l11);
$l22 = (namespace\__loadI64($l11 + 8));
F1209::run($l0, $l1, $l9, $l5, $l8, $l6, $l20, (($l22 === 0)) ? 1299072 : $t135, $l22, $l10, $l14, $l13, $l15);
F1206::run(($l17 + 3752) & 0xFFFFFFFF, $l0, $l1, $l19, $l2, ($l17 + 4112) & 0xFFFFFFFF, $l4, $l6, $l7, 0, 1);
if ((((namespace\__loadI64($l17 + 4128)) < 1))) { goto B447; }
namespace\f64(($l17 + 4112) & 0xFFFFFFFF);
B447:
$t139 = namespace\__loadI32($l17 + 3840);
F111::run(($l17 + 464) & 0xFFFFFFFF, $t139, ($l0 + 2000) & 0xFFFFFFFF);
$t140 = namespace\__loadI64($l0 + 264);
if ((!(($l20 ^ \PHP_INT_MIN) < ($t140 ^ \PHP_INT_MIN)))) { goto B455; }
if ((((namespace\__loadI328U((((((namespace\__loadI32($l0 + 256)) + ((($l20 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 3104) & 0xFFFFFFFF))) === 0))) { goto B460; }
$t145 = namespace\__loadF64($l17 + 472);
$t146 = namespace\__loadF64($l17 + 3768);
$l6 = (($l5 + $l6) - $t145) - $t146;
goto B459;
B460:
$t147 = namespace\__loadF64($l17 + 488);
$l6 = $l5 + $t147;
B459:
$t148 = namespace\__loadF64($l17 + 464);
F1210::run(($l17 + 120) & 0xFFFFFFFF, $t148);
$l5 = (namespace\__loadF64($l17 + 128));
$l7 = (namespace\__loadF64($l17 + 120));
$t151 = namespace\__loadF64($l17 + 480);
F1210::run(($l17 + 104) & 0xFFFFFFFF, $t151);
$l32 = (namespace\__loadF64($l17 + 112));
$l33 = (namespace\__loadF64($l17 + 104));
if ((((namespace\__loadI328U($l14)) !== 1))) { goto B486; }
$t156 = namespace\__loadF64($l13);
$t157 = namespace\__loadF64($l13 + 8);
F1211::run(($l17 + 72) & 0xFFFFFFFF, $t156, $t157, $l7, $l5);
$t158 = namespace\__loadF64($l17 + 72);
$t159 = namespace\__loadF64($l17 + 80);
$l5 = $t158 + $t159;
goto B485;
B486:
if (($l16 & 1)) { goto B499; }
if (((((namespace\__loadI328U($l15)) & 1) === 0))) { goto B498; }
B499:
$l5 = $l7 + $l5;
goto B485;
B498:
$t163 = namespace\__loadF64($l12);
$t164 = namespace\__loadF64($l12 + 8);
F1211::run(($l17 + 88) & 0xFFFFFFFF, $t163, $t164, $l7, $l5);
$l5 = (namespace\__loadF64($l17 + 88));
namespace\__storeF64($l12 + 8, (namespace\__loadF64($l17 + 96)));
namespace\__storeF64($l12, $l5);
$l5 = 0.0;
B485:
$t167 = namespace\__loadF64($l17 + 3752);
$t168 = namespace\__loadF64($l8);
$t169 = $l6 - $t167;
$l6 = $l5 + $t168;
$t170 = namespace\__loadF64($l17 + 3760);
F113::run($l0, ($l17 + 3752) & 0xFFFFFFFF, $t169, $l6 - $t170);
namespace\__storeF64($l13 + 8, $l32);
namespace\__storeF64($l13, $l33);
namespace\__storeI328($l14, 1);
namespace\__storeI328($l15, 1);
$t171 = namespace\__loadF64($l17 + 3776);
namespace\__storeF64($l8, $l6 + $t171);
namespace\f114($l10, ($l17 + 3752) & 0xFFFFFFFF);
goto B27;
B455:
namespace\f48(197957450, 388);
namespace\__trap();
B407:
namespace\f860(($l17 + 4136) & 0xFFFFFFFF);
$l22 = (namespace\__loadI64($l17 + 4128));
$t173 = namespace\__loadI64($l17 + 4120);
if (((((($l22 < -6917529027641081856)) ? (((($l22 >> 56) & 255)) & 31) : $t173) === 0))) { goto B542; }
$t175 = namespace\__loadI32($l11);
$l22 = (namespace\__loadI64($l11 + 8));
$l3 = (($l22 === 0)) ? 1299072 : $t175;
F1209::run($l0, $l1, $l9, $l5, $l8, $l6, $l20, $l3, $l22, $l10, $l14, $l13, $l15);
if ((((namespace\__loadI328U($l14)) === 0))) { goto B553; }
namespace\__storeI328($l14, 0);
$l7 = (namespace\__loadF64($l13));
namespace\__storeI64($l13, 0);
$l32 = (namespace\__loadF64($l13 + 8));
namespace\__storeI64($l13 + 8, 0);
$t181 = namespace\__loadF64($l8);
namespace\__storeF64($l8, ($l7 + $l32) + $t181);
B553:
namespace\__zero24($l17 + 3728);
$t182 = namespace\__loadI64($l0 + 264);
if ((!(($l23 ^ \PHP_INT_MIN) < ($t182 ^ \PHP_INT_MIN)))) { goto B541; }
$t184 = namespace\__loadI64($l0 + 1624);
if ((!(($l27 ^ \PHP_INT_MIN) < ($t184 ^ \PHP_INT_MIN)))) { goto B540; }
$t186 = namespace\__loadI32($l0 + 256);
$t188 = namespace\__loadI32((((((namespace\__loadI32($l0 + 1616)) + ((($l2 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 20) & 0xFFFFFFFF));
F1212::run(($l17 + 3728) & 0xFFFFFFFF, $l1, ($l17 + 4112) & 0xFFFFFFFF, ($t186 + ((($l19 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF, $l19, $t188, $l4);
if ((((namespace\__loadI64($l17 + 4128)) < 1))) { goto B580; }
namespace\f64(($l17 + 4112) & 0xFFFFFFFF);
B580:
$l7 = (namespace\__loadF64($l8));
F1213::run(($l17 + 3696) & 0xFFFFFFFF, $l0, $l1, ($l17 + 3728) & 0xFFFFFFFF, $l5, $l7, $l6, $l19, $l3, $l22);
$l6 = (namespace\__loadF64($l17 + 3720));
$l21 = (namespace\__loadI64($l17 + 3712));
$l23 = (namespace\__loadI64($l17 + 3704));
$l22 = $l23;
$l3 = (namespace\__loadI32($l17 + 3696));
$l0 = $l3;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l22 === 0))) { goto B538; }
namespace\__copy($__bloodpdfEngineM, ($l17 + 464) & 0xFFFFFFFF, $l0, 104);
namespace\f114($l10, ($l17 + 464) & 0xFFFFFFFF);
$l22 = (\is_int($v64 = $l22 + -1) ? $v64 : namespace\__add64($l22, -1));
$l0 = ($l0 + 104) & 0xFFFFFFFF;
continue 1;
}
B542:
if ((($l22 < 1))) { goto B610; }
namespace\f64(($l17 + 4112) & 0xFFFFFFFF);
B610:
if (((($l24 & 1) === 0))) { goto B27; }
$t199 = namespace\__loadI32($l11);
$l22 = (namespace\__loadI64($l11 + 8));
F1209::run($l0, $l1, $l9, $l5, $l8, $l6, $l20, (($l22 === 0)) ? 1299072 : $t199, $l22, $l10, $l14, $l13, $l15);
F1214::run(($l17 + 3592) & 0xFFFFFFFF, $l0, $l1, $l19, $l6, $l7, 1);
$t201 = namespace\__loadI32($l17 + 3680);
F111::run(($l17 + 464) & 0xFFFFFFFF, $t201, ($l0 + 2000) & 0xFFFFFFFF);
$t202 = namespace\__loadI64($l0 + 264);
if ((!(($l20 ^ \PHP_INT_MIN) < ($t202 ^ \PHP_INT_MIN)))) { goto B539; }
if ((((namespace\__loadI328U((((((namespace\__loadI32($l0 + 256)) + ((($l20 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 3104) & 0xFFFFFFFF))) === 0))) { goto B628; }
$t207 = namespace\__loadF64($l17 + 472);
$t208 = namespace\__loadF64($l17 + 3608);
$l6 = (($l5 + $l6) - $t207) - $t208;
goto B627;
B628:
$t209 = namespace\__loadF64($l17 + 488);
$l6 = $l5 + $t209;
B627:
$t210 = namespace\__loadF64($l17 + 464);
F1210::run(($l17 + 56) & 0xFFFFFFFF, $t210);
$l5 = (namespace\__loadF64($l17 + 64));
$l7 = (namespace\__loadF64($l17 + 56));
$t213 = namespace\__loadF64($l17 + 480);
F1210::run(($l17 + 40) & 0xFFFFFFFF, $t213);
$l32 = (namespace\__loadF64($l17 + 48));
$l33 = (namespace\__loadF64($l17 + 40));
if ((((namespace\__loadI328U($l14)) !== 1))) { goto B654; }
$t218 = namespace\__loadF64($l13);
$t219 = namespace\__loadF64($l13 + 8);
F1211::run(($l17 + 8) & 0xFFFFFFFF, $t218, $t219, $l7, $l5);
$t220 = namespace\__loadF64($l17 + 8);
$t221 = namespace\__loadF64($l17 + 16);
$l5 = $t220 + $t221;
goto B653;
B654:
if (($l16 & 1)) { goto B667; }
if (((((namespace\__loadI328U($l15)) & 1) === 0))) { goto B666; }
B667:
$l5 = $l7 + $l5;
goto B653;
B666:
$t225 = namespace\__loadF64($l12);
$t226 = namespace\__loadF64($l12 + 8);
F1211::run(($l17 + 24) & 0xFFFFFFFF, $t225, $t226, $l7, $l5);
$l5 = (namespace\__loadF64($l17 + 24));
namespace\__storeF64($l12 + 8, (namespace\__loadF64($l17 + 32)));
namespace\__storeF64($l12, $l5);
$l5 = 0.0;
B653:
$t229 = namespace\__loadF64($l17 + 3592);
$t230 = namespace\__loadF64($l8);
$t231 = $l6 - $t229;
$l6 = $l5 + $t230;
$t232 = namespace\__loadF64($l17 + 3600);
F113::run($l0, ($l17 + 3592) & 0xFFFFFFFF, $t231, $l6 - $t232);
namespace\__storeF64($l13 + 8, $l32);
namespace\__storeF64($l13, $l33);
namespace\__storeI328($l14, 1);
namespace\__storeI328($l15, 1);
$t233 = namespace\__loadF64($l17 + 3616);
namespace\__storeF64($l8, $l6 + $t233);
namespace\f114($l10, ($l17 + 3592) & 0xFFFFFFFF);
goto B27;
B541:
namespace\f48(197957450, 523);
namespace\__trap();
B540:
namespace\f48(197957450, 531);
namespace\__trap();
B539:
namespace\f48(197957450, 597);
namespace\__trap();
B538:
$l22 = (namespace\__loadI64(0 + 1298840));
$l27 = $l22 & 4294967295;
namespace\__storeI64(0 + 1298840, ((($l27 === 4294967295)) ? 4294967295 : ((\is_int($v64 = $l27 + 1) ? $v64 : namespace\__add64($l27, 1)))) | ($l22 & -4294967296));
namespace\f154($l3, ($l3) ? ((($l21 === 0)) ? $l23 : 0) : $l23, $l21);
namespace\__storeF64($l8, $l7 + $l6);
namespace\__storeI6432(0 + 1298840, $l22);
namespace\__storeI328($l15, 1);
goto B27;
B385:
namespace\f860(($l17 + 4136) & 0xFFFFFFFF);
$l22 = (namespace\__loadI64($l17 + 4128));
$t236 = namespace\__loadI64($l17 + 4120);
$l21 = (($l22 < -6917529027641081856)) ? (((($l22 >> 56) & 255)) & 31) : $t236;
if (($l30 & ((int)(($l21 !== 0))))) { goto B723; }
if (((((int)(($l21 === 0))) === 0))) { goto B722; }
if ((($l22 < 1))) { goto B732; }
namespace\f64(($l17 + 4112) & 0xFFFFFFFF);
B732:
if (((($l24 & 1) === 0))) { goto B27; }
F1214::run(($l17 + 3856) & 0xFFFFFFFF, $l0, $l1, $l19, $l6, $l7, 0);
$t241 = namespace\__loadI32($l17 + 3944);
F111::run(($l17 + 464) & 0xFFFFFFFF, $t241, ($l0 + 2000) & 0xFFFFFFFF);
$t242 = namespace\__loadI64($l0 + 264);
if ((!(($l23 ^ \PHP_INT_MIN) < ($t242 ^ \PHP_INT_MIN)))) { goto B22; }
$l6 = (namespace\__loadF64($l17 + 480));
$l5 = (namespace\__loadF64($l17 + 464));
$l7 = (namespace\__loadF64($l17 + 3880));
$l32 = (namespace\__loadF64($l17 + 472));
$l33 = (namespace\__loadF64($l17 + 488));
$l34 = (namespace\__loadF64($l17 + 3872));
$l0 = ((namespace\__loadI32($l0 + 256)) + ((($l19 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t251 = namespace\__loadI32($l0 + 1952);
$t252 = namespace\__loadI64((($l0 + 1960) & 0xFFFFFFFF));
$t253 = namespace\__loadI3216U($l0 + 3012);
$t254 = namespace\__loadI328U($l0 + 3049);
$l3 = (F1172::run($l1, $t251, $t252, $t253, $t254, 100.0));
$l2 = (F1215::run(($l17 + 3856) & 0xFFFFFFFF));
$l6 = $l6 + ($l7 + $l5);
namespace\__storeF64($l17 + 232, $l6);
namespace\__storeI328($l17 + 216, 8);
namespace\__storeI32($l17 + 224, $l2);
F1205::run(($l17 + 464) & 0xFFFFFFFF, $l0);
F1190::run($l9, ($l17 + 216) & 0xFFFFFFFF, ($l17 + 464) & 0xFFFFFFFF, $l3, $l32 + ($l34 + $l33), $l6, 0.0, $l6, $l4);
goto B27;
B723:
F1195::run(($l17 + 464) & 0xFFFFFFFF, $l0, $l1, $l9, $l19, $l20, $l6, $l4);
$t257 = namespace\__loadI64($l0 + 264);
if ((!(($l23 ^ \PHP_INT_MIN) < ($t257 ^ \PHP_INT_MIN)))) { goto B26; }
$t259 = namespace\__loadI64($l0 + 1624);
if ((!(($l27 ^ \PHP_INT_MIN) < ($t259 ^ \PHP_INT_MIN)))) { goto B25; }
$t261 = namespace\__loadI32($l0 + 256);
$t263 = namespace\__loadI32((((((namespace\__loadI32($l0 + 1616)) + ((($l2 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 20) & 0xFFFFFFFF));
F1216::run($l9, $l1, ($l17 + 4112) & 0xFFFFFFFF, ($t261 + ((($l19 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF, $l19, $t263, $l4, 0);
if ((((namespace\__loadI64($l17 + 4128)) < 1))) { goto B786; }
namespace\f64(($l17 + 4112) & 0xFFFFFFFF);
B786:
F1197::run($l9, ($l17 + 464) & 0xFFFFFFFF);
namespace\f64(($l17 + 536) & 0xFFFFFFFF);
goto B27;
B722:
$t266 = namespace\__loadI64($l0 + 264);
if ((!(($l23 ^ \PHP_INT_MIN) < ($t266 ^ \PHP_INT_MIN)))) { goto B24; }
$t268 = namespace\__loadI64($l0 + 1624);
if ((!(($l27 ^ \PHP_INT_MIN) < ($t268 ^ \PHP_INT_MIN)))) { goto B23; }
$t270 = namespace\__loadI32($l0 + 256);
$t272 = namespace\__loadI32((((((namespace\__loadI32($l0 + 1616)) + ((($l2 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 20) & 0xFFFFFFFF));
F1216::run($l9, $l1, ($l17 + 4112) & 0xFFFFFFFF, ($t270 + ((($l19 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF, $l19, $t272, $l4, $l30);
if ((((namespace\__loadI64($l17 + 4128)) < 1))) { goto B27; }
namespace\f64(($l17 + 4112) & 0xFFFFFFFF);
B27:
$__bloodpdfEngineG0 = ($l17 + 7264) & 0xFFFFFFFF;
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
