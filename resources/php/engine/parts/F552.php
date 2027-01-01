<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F552 {
public static function run($l0, $l1, $l2, $l3, $l4) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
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
$l20 = 0.0;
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
$l5 = ($__bloodpdfEngineG0 - 1104) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l5;
namespace\__fill($__bloodpdfEngineM, ($l5 + 432) & 0xFFFFFFFF, 0, 224);
if ((((namespace\__loadI64($l0 + 3032)) === 0))) { goto B33; }
if ((($l2 === 0))) { goto B33; }
$t3 = namespace\__loadI64($l0 + 2648);
$l6 = $l3;
if ((!(($l6 ^ \PHP_INT_MIN) < ($t3 ^ \PHP_INT_MIN)))) { goto B33; }
$t5 = namespace\__loadI32($l0 + 2640);
$l7 = (($l3 * 920) & 0xFFFFFFFF);
$l3 = ($t5 + $l7) & 0xFFFFFFFF;
$t6 = namespace\__loadF64($l3 + 824);
$t7 = namespace\__loadF64($l3 + 856);
F804::run(($l5 + 928) & 0xFFFFFFFF, $l3, $t6, $t7);
$l8 = ($l0 + 3048) & 0xFFFFFFFF;
$l9 = ($l0 + 2144) & 0xFFFFFFFF;
$l10 = ((($l5 + 432) & 0xFFFFFFFF) + 176) & 0xFFFFFFFF;
$l11 = ((($l5 + 432) & 0xFFFFFFFF) + 152) & 0xFFFFFFFF;
$l12 = ((($l5 + 432) & 0xFFFFFFFF) + 128) & 0xFFFFFFFF;
$l13 = ((($l5 + 432) & 0xFFFFFFFF) + 104) & 0xFFFFFFFF;
$l14 = ($l5 + 160) & 0xFFFFFFFF;
$l15 = ((($l5 + 48) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
$l16 = ((($l5 + 704) & 0xFFFFFFFF) + 176) & 0xFFFFFFFF;
$l17 = ((($l5 + 704) & 0xFFFFFFFF) + 152) & 0xFFFFFFFF;
$l18 = ((($l5 + 704) & 0xFFFFFFFF) + 128) & 0xFFFFFFFF;
$l19 = ((($l5 + 704) & 0xFFFFFFFF) + 104) & 0xFFFFFFFF;
$l20 = (F805::run(($l5 + 928) & 0xFFFFFFFF));
$l21 = $l4 & 1;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l2 === 0))) { goto B33; }
$l22 = (namespace\__loadI64($l0 + 3032));
$l3 = (namespace\__loadI32($l1));
$l23 = $l3;
if ((!(($l23 ^ \PHP_INT_MIN) < ($l22 ^ \PHP_INT_MIN)))) { goto B70; }
$l24 = (namespace\__loadI32($l0 + 3024));
$l4 = (($l3 * 232) & 0xFFFFFFFF);
$l25 = ($l24 + $l4) & 0xFFFFFFFF;
if ((((namespace\__loadI328U($l25)) === 0))) { goto B70; }
if (($l21)) { goto B92; }
$l26 = ((namespace\__loadI32($l0 + 3240)) + 1) & 0xFFFFFFFF;
if ((($l26 === 0))) { goto B91; }
namespace\__storeI32($l0 + 3240, $l26);
if ((((namespace\__loadI64($l0 + 3040)) === 0))) { goto B101; }
$l27 = 0;
namespace\__storeI328($l25, 0);
goto B100;
B101:
namespace\__store24($l5 + 1080, 0, $l22, $l24);
F806::run(($l5 + 1080) & 0xFFFFFFFF, $l22, $l22);
$l24 = (namespace\__loadI32($l5 + 1080));
$l22 = (namespace\__loadI64($l5 + 1088));
$l28 = (namespace\__loadI64($l5 + 1096));
namespace\__store24($l0 + 3024, $l28, $l22, $l24);
$l25 = ($l24 + $l4) & 0xFFFFFFFF;
$l27 = (namespace\__loadI328U($l25));
namespace\__storeI328($l25, 0);
if ((($l27 === 0))) { goto B92; }
$l27 = (int)(($l28 === 0));
B100:
namespace\__copy($__bloodpdfEngineM, ($l5 + 704) & 0xFFFFFFFF, ((($l24 + $l4) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF, 224);
$t26 = namespace\__loadI32($l5 + 908);
if ((($l26 === $t26))) { goto B133; }
if ((((namespace\__loadI328U($l5 + 924)) !== 1))) { goto B137; }
if ((((namespace\__loadI32($l5 + 912)) === 4294967295))) { goto B137; }
$l28 = (namespace\__loadI64($l19 + 16));
namespace\__storeI64($l5 + 696, $l28);
namespace\__storeI64($l5 + 688, (namespace\__loadI64($l19 + 8)));
namespace\__storeI64($l5 + 680, (namespace\__loadI64($l19)));
if ((($l28 > 0))) { goto B152; }
if ((($l28 !== -5764607523034234880))) { goto B151; }
B152:
namespace\f73(($l5 + 680) & 0xFFFFFFFF);
$l28 = (namespace\__loadI64($l5 + 696));
B151:
$t38 = namespace\__loadI328U($l5 + 922);
F807::run(($l5 + 24) & 0xFFFFFFFF, $t38, $l26);
$l29 = (namespace\__loadI64($l5 + 40));
namespace\__storeI64($l5 + 424, $l29);
$l30 = (namespace\__loadI64($l5 + 32));
namespace\__storeI64($l5 + 416, $l30);
$l31 = (namespace\__loadI32($l5 + 28));
namespace\__storeI32($l5 + 412, $l31);
$l25 = (namespace\__loadI32($l5 + 24));
namespace\__storeI32($l5 + 408, $l25);
$t43 = namespace\__loadI64($l5 + 688);
if ((((int)(($l28 !== (PHP_INT_MIN)))) & ((int)((($l28 | $t43) !== 0))))) { goto B177; }
if ((namespace\__ltu64(-6917529027641081857, $l29))) { goto B177; }
namespace\__storeI64($l5 + 696, $l29);
namespace\__storeI64($l5 + 688, $l30);
namespace\__storeI32($l5 + 684, $l31);
namespace\__storeI32($l5 + 680, $l25);
goto B176;
B177:
$l31 = (int)(($l29 < -6917529027641081856));
F92::run(($l5 + 680) & 0xFFFFFFFF, ($l31) ? (($l5 + 408) & 0xFFFFFFFF) : $l25, ($l31) ? (((($l29 >> 56) & 255)) & 31) : $l30, 1530653211);
if ((($l29 < 1))) { goto B176; }
if ((((namespace\__loadI64($l5 + 424)) < 1))) { goto B176; }
namespace\f64(($l5 + 408) & 0xFFFFFFFF);
B176:
$t49 = namespace\__loadI32($l5 + 832);
$l28 = (namespace\__loadI64($l5 + 848));
$l25 = (int)(($l28 < -6917529027641081856));
$t51 = namespace\__loadI64($l5 + 840);
F92::run(($l5 + 680) & 0xFFFFFFFF, ($l25) ? $l18 : $t49, ($l25) ? (((($l28 >> 56) & 255)) & 31) : $t51, 1530653211);
$l28 = (namespace\__loadI64($l0 + 2648));
if ((!(($l6 ^ \PHP_INT_MIN) < ($l28 ^ \PHP_INT_MIN)))) { goto B90; }
$l25 = (namespace\__loadI32($l5 + 912));
namespace\__storeI64($l15, (namespace\__loadI64($l5 + 680)));
namespace\__storeI64($l15 + 8, (namespace\__loadI64($l5 + 688)));
namespace\__storeI64($l15 + 16, (namespace\__loadI64($l5 + 696)));
namespace\__storeI32($l5 + 48, $l25);
$l25 = (namespace\__loadI32($l0 + 2640));
if ((((namespace\__loadI64($l0 + 2656)) !== 0))) { goto B219; }
namespace\__store24($l5 + 1080, 0, $l28, $l25);
F559::run(($l5 + 1080) & 0xFFFFFFFF, $l28, $l28, 1530653211);
$l25 = (namespace\__loadI32($l5 + 1080));
$l28 = (namespace\__loadI64($l5 + 1088));
namespace\__store24($l0 + 2640, (namespace\__loadI64($l5 + 1096)), $l28, $l25);
B219:
F808::run(((($l25 + $l7) & 0xFFFFFFFF) + 784) & 0xFFFFFFFF, ($l5 + 48) & 0xFFFFFFFF);
B137:
if ((((namespace\__loadI328U($l5 + 925)) !== 1))) { goto B240; }
if ((((namespace\__loadI32($l5 + 916)) === 4294967295))) { goto B240; }
$l28 = (namespace\__loadI64($l17 + 16));
namespace\__storeI64($l5 + 672, $l28);
namespace\__storeI64($l5 + 664, (namespace\__loadI64($l17 + 8)));
namespace\__storeI64($l5 + 656, (namespace\__loadI64($l17)));
if ((($l28 > 0))) { goto B255; }
if ((($l28 !== -5764607523034234880))) { goto B254; }
B255:
namespace\f73(($l5 + 656) & 0xFFFFFFFF);
$l28 = (namespace\__loadI64($l5 + 672));
B254:
$t74 = namespace\__loadI328U($l5 + 923);
F807::run($l5, $t74, $l26);
$l29 = (namespace\__loadI64($l5 + 16));
namespace\__storeI64($l5 + 400, $l29);
$l30 = (namespace\__loadI64($l5 + 8));
namespace\__storeI64($l5 + 392, $l30);
$l31 = (namespace\__loadI32($l5 + 4));
namespace\__storeI32($l5 + 388, $l31);
$l25 = (namespace\__loadI32($l5));
namespace\__storeI32($l5 + 384, $l25);
$t79 = namespace\__loadI64($l5 + 664);
if ((((int)(($l28 !== (PHP_INT_MIN)))) & ((int)((($l28 | $t79) !== 0))))) { goto B280; }
if ((namespace\__ltu64(-6917529027641081857, $l29))) { goto B280; }
namespace\__storeI64($l5 + 672, $l29);
namespace\__storeI64($l5 + 664, $l30);
namespace\__storeI32($l5 + 660, $l31);
namespace\__storeI32($l5 + 656, $l25);
goto B279;
B280:
$l31 = (int)(($l29 < -6917529027641081856));
F92::run(($l5 + 656) & 0xFFFFFFFF, ($l31) ? (($l5 + 384) & 0xFFFFFFFF) : $l25, ($l31) ? (((($l29 >> 56) & 255)) & 31) : $l30, 1530653211);
if ((($l29 < 1))) { goto B279; }
if ((((namespace\__loadI64($l5 + 400)) < 1))) { goto B279; }
namespace\f64(($l5 + 384) & 0xFFFFFFFF);
B279:
$t85 = namespace\__loadI32($l5 + 880);
$l28 = (namespace\__loadI64($l5 + 896));
$l25 = (int)(($l28 < -6917529027641081856));
$t87 = namespace\__loadI64($l5 + 888);
F92::run(($l5 + 656) & 0xFFFFFFFF, ($l25) ? $l16 : $t85, ($l25) ? (((($l28 >> 56) & 255)) & 31) : $t87, 1530653211);
$l28 = (namespace\__loadI64($l0 + 2648));
if ((!(($l6 ^ \PHP_INT_MIN) < ($l28 ^ \PHP_INT_MIN)))) { goto B89; }
$l25 = (namespace\__loadI32($l5 + 916));
namespace\__storeI64($l15, (namespace\__loadI64($l5 + 656)));
namespace\__storeI64($l15 + 8, (namespace\__loadI64($l5 + 664)));
namespace\__storeI64($l15 + 16, (namespace\__loadI64($l5 + 672)));
namespace\__storeI32($l5 + 48, $l25);
$l25 = (namespace\__loadI32($l0 + 2640));
if ((((namespace\__loadI64($l0 + 2656)) !== 0))) { goto B322; }
namespace\__store24($l5 + 1080, 0, $l28, $l25);
F559::run(($l5 + 1080) & 0xFFFFFFFF, $l28, $l28, 1530653211);
$l25 = (namespace\__loadI32($l5 + 1080));
$l28 = (namespace\__loadI64($l5 + 1088));
namespace\__store24($l0 + 2640, (namespace\__loadI64($l5 + 1096)), $l28, $l25);
B322:
F808::run(((($l25 + $l7) & 0xFFFFFFFF) + 784) & 0xFFFFFFFF, ($l5 + 48) & 0xFFFFFFFF);
B240:
namespace\__storeI32($l5 + 908, $l26);
B133:
namespace\__copy($__bloodpdfEngineM, $l14, ($l5 + 704) & 0xFFFFFFFF, 224);
if ((!(($l23 ^ \PHP_INT_MIN) < ($l22 ^ \PHP_INT_MIN)))) { goto B88; }
if ((($l27 === 0))) { goto B348; }
namespace\__store24($l5 + 1080, 0, $l22, $l24);
F806::run(($l5 + 1080) & 0xFFFFFFFF, $l22, $l22);
$l24 = (namespace\__loadI32($l5 + 1080));
$l22 = (namespace\__loadI64($l5 + 1088));
namespace\__store24($l0 + 3024, (namespace\__loadI64($l5 + 1096)), $l22, $l24);
B348:
$l24 = ($l24 + $l4) & 0xFFFFFFFF;
if ((((namespace\__loadI328U($l24)) !== 1))) { goto B366; }
F809::run($l24);
B366:
namespace\__storeI328($l24, 1);
namespace\__copy($__bloodpdfEngineM, ($l24 + 1) & 0xFFFFFFFF, ($l5 + 153) & 0xFFFFFFFF, 231);
$l22 = (namespace\__loadI64($l0 + 3032));
B92:
if ((!(($l23 ^ \PHP_INT_MIN) < ($l22 ^ \PHP_INT_MIN)))) { goto B87; }
$l26 = (namespace\__loadI32($l0 + 3024));
$l24 = ($l26 + $l4) & 0xFFFFFFFF;
if (((namespace\__loadI328U($l24)))) { goto B381; }
$l32 = 0.0;
goto B380;
B381:
$l32 = (F810::run(($l24 + 8) & 0xFFFFFFFF, $l9));
B380:
$l23 = (namespace\__loadI64($l0 + 2648));
if ((!(($l6 ^ \PHP_INT_MIN) < ($l23 ^ \PHP_INT_MIN)))) { goto B86; }
$l25 = (namespace\__loadI32($l0 + 2640));
$l24 = ($l25 + $l7) & 0xFFFFFFFF;
$t116 = namespace\__loadF64((($l24 + 896) & 0xFFFFFFFF));
$l32 = $l32 + $t116;
if ((((namespace\__loadI328U($l5 + 992)) !== 1))) { goto B403; }
if ((((namespace\__loadI64((($l24 + 744) & 0xFFFFFFFF))) === 0))) { goto B403; }
$t121 = namespace\__loadF64($l5 + 1000);
if (((((int)(($l32 > ($t121 + (0.5))))) === 0))) { goto B403; }
namespace\__storeI32((namespace\f74($l8, 4, 1530653211)), $l3);
goto B70;
B403:
if ((((namespace\__loadI64($l0 + 3040)) !== 0))) { goto B417; }
namespace\__store24($l5 + 1080, 0, $l22, $l26);
F806::run(($l5 + 1080) & 0xFFFFFFFF, $l22, $l22);
$l26 = (namespace\__loadI32($l5 + 1080));
$l22 = (namespace\__loadI64($l5 + 1088));
namespace\__store24($l0 + 3024, (namespace\__loadI64($l5 + 1096)), $l22, $l26);
B417:
$l3 = ($l26 + $l4) & 0xFFFFFFFF;
$l4 = (namespace\__loadI328U($l3));
namespace\__storeI328($l3, 0);
if ((($l4 === 0))) { goto B70; }
namespace\__copy($__bloodpdfEngineM, ($l5 + 432) & 0xFFFFFFFF, ($l3 + 8) & 0xFFFFFFFF, 224);
if ((((namespace\__loadI64($l5 + 552)) < 1))) { goto B443; }
namespace\f64($l13);
B443:
namespace\__zero24($l13);
if ((((namespace\__loadI64($l5 + 576)) < 1))) { goto B452; }
namespace\f64($l12);
B452:
namespace\__zero24($l12);
if ((((namespace\__loadI64($l5 + 600)) < 1))) { goto B461; }
namespace\f64($l11);
B461:
namespace\__zero24($l11);
if ((((namespace\__loadI64($l5 + 624)) < 1))) { goto B85; }
namespace\f64($l10);
goto B85;
B91:
namespace\f45(765326605, 80);
namespace\__trap();
B90:
namespace\f48(765326605, 130);
namespace\__trap();
B89:
namespace\f48(765326605, 166);
namespace\__trap();
B88:
namespace\f48(765326605, 178);
namespace\__trap();
B87:
namespace\f48(765326605, 190);
namespace\__trap();
B86:
namespace\f48(765326605, 201);
namespace\__trap();
B85:
namespace\__zero24($l10);
$l4 = ((namespace\__loadI32((($l24 + 912) & 0xFFFFFFFF))) + 1) & 0xFFFFFFFF;
if ((($l4 === 0))) { goto B69; }
$l24 = 0;
if ((((namespace\__loadI64($l0 + 2656)) !== 0))) { goto B502; }
namespace\__store24($l5 + 1080, 0, $l23, $l25);
F559::run(($l5 + 1080) & 0xFFFFFFFF, $l23, $l23, 1530653211);
$l25 = (namespace\__loadI32($l5 + 1080));
$l23 = (namespace\__loadI64($l5 + 1088));
$l22 = (namespace\__loadI64($l5 + 1096));
namespace\__store24($l0 + 2640, $l22, $l23, $l25);
$l24 = (int)(($l22 === 0));
B502:
$l3 = ($l25 + $l7) & 0xFFFFFFFF;
namespace\__storeF64((($l3 + 896) & 0xFFFFFFFF), $l32);
namespace\__storeI32((($l3 + 912) & 0xFFFFFFFF), $l4);
namespace\__storeF64((($l3 + 888) & 0xFFFFFFFF), $l20 + $l32);
$l4 = (namespace\__loadI328U($l5 + 648));
namespace\__storeI328((namespace\f74(($l3 + 760) & 0xFFFFFFFF, 1, 2263002861)), $l4);
if ((!(($l6 ^ \PHP_INT_MIN) < ($l23 ^ \PHP_INT_MIN)))) { goto B64; }
namespace\__copy($__bloodpdfEngineM, ($l5 + 48) & 0xFFFFFFFF, ($l5 + 432) & 0xFFFFFFFF, 104);
namespace\__fill($__bloodpdfEngineM, ($l5 + 432) & 0xFFFFFFFF, 0, 104);
if ((($l24 === 0))) { goto B535; }
namespace\__store24($l5 + 1080, 0, $l23, $l25);
F559::run(($l5 + 1080) & 0xFFFFFFFF, $l23, $l23, 1530653211);
$l25 = (namespace\__loadI32($l5 + 1080));
$l22 = (namespace\__loadI64($l5 + 1088));
namespace\__store24($l0 + 2640, (namespace\__loadI64($l5 + 1096)), $l22, $l25);
B535:
$t153 = namespace\f74(((($l25 + $l7) & 0xFFFFFFFF) + 736) & 0xFFFFFFFF, 104, 2263002861);
namespace\__copy($__bloodpdfEngineM, $t153, ($l5 + 48) & 0xFFFFFFFF, 104);
B70:
$l2 = (\is_int($v64 = $l2 + -1) ? $v64 : namespace\__add64($l2, -1));
$l1 = ($l1 + 4) & 0xFFFFFFFF;
continue 1;
B69:
break;
}
namespace\f45(765326605, 247);
namespace\__trap();
B64:
namespace\f48(765326605, 287);
namespace\__trap();
B33:
$__bloodpdfEngineG0 = ($l5 + 1104) & 0xFFFFFFFF;
}
}
