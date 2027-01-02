<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1751 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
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
$l20 = 0;
$l21 = 0;
$l22 = 0.0;
$l23 = 0.0;
$l24 = 0;
$l25 = 0.0;
$l26 = 0;
$l8 = ($__bloodpdfEngineG0 - 624) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l8;
namespace\__zero24($l8 + 128);
namespace\__storeI64($l8 + 120, 0);
if ((($l6 > 24))) { goto B29; }
$l9 = (namespace\__loadI32($l7 + 8));
if ((($l9 === 0))) { goto B29; }
$l10 = (namespace\__loadI64($l1 + 152));
if (((($l2 ^ \PHP_INT_MIN) < ($l10 ^ \PHP_INT_MIN)))) { goto B28; }
B29:
namespace\__fill($__bloodpdfEngineM, $l0, 0, 49);
goto B27;
B28:
namespace\__storeI32($l7 + 8, ($l9 + 4294967295) & 0xFFFFFFFF);
F906::run(($l8 + 96) & 0xFFFFFFFF, $l1, $l2);
$l11 = (namespace\__loadI64($l8 + 112));
namespace\__storeI64($l8 + 560, $l11);
$l12 = (namespace\__loadI64($l8 + 104));
namespace\__storeI64($l8 + 552, $l12);
namespace\__storeI32($l8 + 548, (namespace\__loadI32($l8 + 100)));
$l13 = (namespace\__loadI32($l8 + 96));
namespace\__storeI32($l8 + 544, $l13);
$l9 = (int)(($l11 < -6917529027641081856));
$l14 = ($l9) ? (($l8 + 544) & 0xFFFFFFFF) : $l13;
$l15 = 0;
$l16 = 1;
$l12 = ($l9) ? (((($l11 >> 56) & 255)) & 31) : $l12;
$l17 = (\is_int($v64 = $l12 + -2) ? $v64 : namespace\__add64($l12, -2));
if ((!((8 ^ \PHP_INT_MIN) < ($l17 ^ \PHP_INT_MIN)))) { goto B64; }
$l9 = 1;
goto B63;
B64:
$l9 = 1;
$t10 = ($l17 & 0xFFFFFFFF);
if ($t10 === 0) { goto B78; } elseif ($t10 === 1) { goto B63; } elseif ($t10 === 2) { goto B77; } elseif ($t10 === 3) { goto B73; } elseif ($t10 === 4) { goto B75; } elseif ($t10 === 5) { goto B76; } elseif ($t10 === 6) { goto B63; } elseif ($t10 === 7) { goto B63; } elseif ($t10 === 8) { goto B74; } else { goto B78; }
B78:
$l16 = 1;
$t11 = namespace\__loadI328U(((((($l11 < -6917529027641081856)) ? (($l8 + 544) & 0xFFFFFFFF) : $l13) + 1) & 0xFFFFFFFF));
$t12 = namespace\__loadI328U($l14);
$l13 = ((($t11 << (8 & 31)) & 0xFFFFFFFF) | $t12) & 65535;
if ((($l13 === 26989))) { goto B62; }
if ((($l13 === 28269))) { goto B62; }
$l9 = 1;
$l18 = 1;
$l19 = 1;
if ((($l13 !== 28525))) { goto B63; }
goto B61;
B77:
$l15 = 0;
$l16 = 0;
if ((((namespace\f21($l14, 1056968, 4)) === 0))) { goto B99; }
$l16 = (int)(((namespace\f21($l14, 1050366, 4)) !== 0));
B99:
$l9 = (namespace\__loadI32($l14));
$l9 = ((int)(($l9 !== 1651864429))) & ((int)(($l9 !== 1886745453)));
goto B63;
B76:
$l16 = 1;
$l15 = 0;
$l9 = 1;
$l18 = 0;
$l19 = 0;
$t20 = namespace\__loadI6432U(((((($l11 < -6917529027641081856)) ? (($l8 + 544) & 0xFFFFFFFF) : $l13) + 3) & 0xFFFFFFFF));
$t21 = namespace\__loadI6432U($l14);
if ((((($t20 << (32 & 63)) | $t21) !== 8103509970918929261))) { goto B63; }
goto B61;
B75:
$l16 = 1;
$l15 = 0;
$l9 = 1;
$l18 = 0;
$l19 = 0;
$t23 = namespace\__loadI6432U(((((($l11 < -6917529027641081856)) ? (($l8 + 544) & 0xFFFFFFFF) : $l13) + 2) & 0xFFFFFFFF));
$t24 = namespace\__loadI6432U($l14);
if ((((($t23 << (32 & 63)) | $t24) !== 8243105118265701741))) { goto B63; }
goto B61;
B74:
$l16 = 1;
$l15 = 0;
$l9 = 1;
$l18 = 0;
$l19 = 0;
if ((((namespace\f21($l14, 1053797, 10)) === 0))) { goto B61; }
goto B63;
B73:
$l9 = 1;
$l18 = 0;
$l16 = (int)(((namespace\f21($l14, 1050671, 5)) !== 0));
$t29 = namespace\__loadI6432U(((((($l11 < -6917529027641081856)) ? (($l8 + 544) & 0xFFFFFFFF) : $l13) + 1) & 0xFFFFFFFF));
$t30 = namespace\__loadI6432U($l14);
$l17 = ($t29 << (32 & 63)) | $t30;
$l15 = (int)(($l17 === 8392569456515445869));
$l19 = $l15;
if ((($l17 === 8243124913787268973))) { goto B61; }
B63:
if ((($l16 === 0))) { goto B155; }
if ((($l9 === 0))) { goto B155; }
$l18 = $l9;
$l19 = $l15;
if (($l15)) { goto B61; }
$l17 = (\is_int($v64 = $l12 + -5) ? $v64 : namespace\__add64($l12, -5));
if ((((4 ^ \PHP_INT_MIN) < ($l17 ^ \PHP_INT_MIN)))) { goto B165; }
$t36 = ($l17 & 0xFFFFFFFF);
if ($t36 === 0) { goto B171; } elseif ($t36 === 1) { goto B165; } elseif ($t36 === 2) { goto B165; } elseif ($t36 === 3) { goto B165; } elseif ($t36 === 4) { goto B170; } else { goto B171; }
B171:
$l19 = 0;
$l18 = 1;
if (((namespace\f21($l14, 1060745, 5)))) { goto B169; }
goto B164;
B170:
if (((namespace\f21($l14, 1053511, 9)))) { goto B165; }
$l19 = 0;
$l18 = 1;
goto B164;
B169:
$l16 = 1;
if ((((namespace\f21($l14, 1050894, 5)) === 0))) { goto B61; }
B165:
if ((($l11 < 1))) { goto B194; }
namespace\f64(($l8 + 544) & 0xFFFFFFFF);
B194:
namespace\__fill($__bloodpdfEngineM, $l0, 0, 49);
goto B27;
B164:
$l16 = 1;
goto B61;
B155:
$l18 = $l9;
$l19 = $l15;
goto B61;
B62:
$l18 = 1;
$l19 = 1;
B61:
namespace\__zero24($l8 + 520);
namespace\__fill($__bloodpdfEngineM, ($l8 + 464) & 0xFFFFFFFF, 0, 48);
namespace\__storeI328($l8 + 512, 1);
namespace\f93(($l8 + 440) & 0xFFFFFFFF, 16);
$l20 = ($l6 + 1) & 0xFFFFFFFF;
$l6 = (namespace\__loadI32((((namespace\__loadI32($l1 + 144)) + ((($l2 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 4));
$l21 = \unpack('q', \pack('e', $l5))[1];
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l6 === 4294967295))) { goto B230; }
$l15 = (namespace\__loadI32($l7 + 8));
if (($l15)) { goto B233; }
if ((((namespace\__loadI64($l8 + 456)) === 0))) { goto B238; }
namespace\f80((namespace\__loadI6432U($l8 + 440)));
B238:
$t52 = namespace\__loadI32($l8 + 464);
$t53 = namespace\__loadI64($l8 + 472);
$t54 = namespace\__loadI64($l8 + 480);
F1752::run($t52, $t53, $t54);
$t55 = namespace\__loadI32($l8 + 520);
$t56 = namespace\__loadI64($l8 + 528);
$t57 = namespace\__loadI64($l8 + 536);
F1896::run($t55, $t56, $t57);
if ((($l11 < 1))) { goto B253; }
namespace\f64(($l8 + 544) & 0xFFFFFFFF);
B253:
namespace\__fill($__bloodpdfEngineM, $l0, 0, 49);
goto B27;
B233:
$l17 = $l6;
if ((!(($l17 ^ \PHP_INT_MIN) < ($l10 ^ \PHP_INT_MIN)))) { goto B229; }
$l9 = ((namespace\__loadI32($l1 + 144)) + ((($l6 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l13 = (namespace\__loadI328U($l9 + 26));
if ((($l13 !== 1))) { goto B264; }
if ((($l12 !== 9))) { goto B271; }
if (((namespace\f21($l14, 1053511, 9)))) { goto B271; }
if ((((namespace\__loadI64($l8 + 528)) === 0))) { goto B271; }
if (((F536::run($l1, $l6, 1223192)) & 1)) { goto B280; }
if (((((F536::run($l1, $l6, 1223240)) & 1) === 0))) { goto B271; }
B280:
$l6 = 4294967295;
if ((!(($l17 ^ \PHP_INT_MIN) < ($l10 ^ \PHP_INT_MIN)))) { goto B289; }
$l6 = (namespace\__loadI32($l9 + 8));
B289:
namespace\__storeI32($l7 + 8, ($l15 + 4294967295) & 0xFFFFFFFF);
continue 1;
B271:
if (($l19)) { goto B305; }
$l17 = (namespace\__loadI64($l8 + 528));
if (($l16 & ((int)(((2 ^ \PHP_INT_MIN) < ($l17 ^ \PHP_INT_MIN)))))) { goto B305; }
if ((($l18 === 0))) { goto B304; }
$l22 = $l5;
if ((($l12 !== 5))) { goto B298; }
if (((namespace\f21($l14, 1050894, 5)))) { goto B303; }
if ((($l17 === 0))) { goto B303; }
goto B301;
B305:
if ((((namespace\__loadI64($l8 + 456)) === 0))) { goto B324; }
namespace\f80((namespace\__loadI6432U($l8 + 440)));
B324:
$t85 = namespace\__loadI32($l8 + 464);
$t86 = namespace\__loadI64($l8 + 472);
$t87 = namespace\__loadI64($l8 + 480);
F1752::run($t85, $t86, $t87);
$t88 = namespace\__loadI32($l8 + 520);
$t89 = namespace\__loadI64($l8 + 528);
$t90 = namespace\__loadI64($l8 + 536);
F1896::run($t88, $t89, $t90);
if ((($l11 < 1))) { goto B339; }
namespace\f64(($l8 + 544) & 0xFFFFFFFF);
B339:
namespace\__fill($__bloodpdfEngineM, $l0, 0, 49);
goto B27;
B304:
if ((($l17 !== 0))) { goto B302; }
$l22 = $l5;
if ((($l12 !== 5))) { goto B298; }
B303:
$l15 = (int)(((namespace\f21($l14, 1060745, 5)) === 0));
goto B300;
B302:
$l23 = 0.7;
if ((($l12 !== 5))) { goto B299; }
B301:
$l15 = 1;
B300:
$l13 = (namespace\f21($l14, 1060745, 5));
$l22 = $l5;
if ((($l15 === 0))) { goto B298; }
$l23 = ($l13) ? (0.7) : (0.91);
B299:
$l22 = $l5;
$l23 = $l5 * $l23;
$l23 = (($l23 > (4.0))) ? $l23 : (4.0);
if ((($l5 < $l23))) { goto B298; }
if ((($l5 == $l23))) { goto B375; }
$l22 = $l23;
goto B298;
B375:
$l22 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l23))[1]) | $l21)))[1];
B298:
F1751::run(($l8 + 384) & 0xFFFFFFFF, $l1, $l6, $l3, $l4, $l22, $l20, $l7);
if (((namespace\__loadI328U($l8 + 432)))) { goto B384; }
$t102 = namespace\__loadI32($l8 + 384);
$t103 = namespace\__loadI64($l8 + 392);
$t104 = namespace\__loadI64($l8 + 400);
F1752::run($t102, $t103, $t104);
if ((((namespace\__loadI64($l8 + 456)) === 0))) { goto B392; }
namespace\f80((namespace\__loadI6432U($l8 + 440)));
B392:
$t108 = namespace\__loadI32($l8 + 464);
$t109 = namespace\__loadI64($l8 + 472);
$t110 = namespace\__loadI64($l8 + 480);
F1752::run($t108, $t109, $t110);
$t111 = namespace\__loadI32($l8 + 520);
$t112 = namespace\__loadI64($l8 + 536);
F1896::run($t111, $l17, $t112);
if ((($l11 < 1))) { goto B406; }
namespace\f64(($l8 + 544) & 0xFFFFFFFF);
B406:
namespace\__fill($__bloodpdfEngineM, $l0, 0, 49);
goto B27;
B384:
if (($l16)) { goto B414; }
$t115 = namespace\__loadF64($l8 + 488);
F1897::run(($l8 + 464) & 0xFFFFFFFF, ($l8 + 384) & 0xFFFFFFFF, $t115, 0.0);
$t116 = namespace\__loadI32($l8 + 384);
$t117 = namespace\__loadI64($l8 + 392);
$t118 = namespace\__loadI64($l8 + 400);
F1752::run($t116, $t117, $t118);
goto B225;
B414:
$t119 = namespace\f69(($l8 + 520) & 0xFFFFFFFF, 56, 4020410099);
namespace\__copy($__bloodpdfEngineM, $t119, ($l8 + 384) & 0xFFFFFFFF, 56);
goto B225;
B264:
namespace\__storeI32($l7 + 8, ($l15 + 4294967295) & 0xFFFFFFFF);
if ((($l13 === 2))) { goto B226; }
goto B225;
B230:
if ((($l19 === 0))) { goto B438; }
$t122 = namespace\__loadI32($l8 + 464);
$t123 = namespace\__loadI64($l8 + 472);
$t124 = namespace\__loadI64($l8 + 480);
F1752::run($t122, $t123, $t124);
$t125 = namespace\__loadI32($l8 + 520);
$t126 = namespace\__loadI64($l8 + 528);
$t127 = namespace\__loadI64($l8 + 536);
F1896::run($t125, $t126, $t127);
F734::run(($l8 + 24) & 0xFFFFFFFF, ($l8 + 440) & 0xFFFFFFFF);
namespace\__storeI32($l8 + 340, 0);
$l10 = (namespace\__loadI64($l8 + 40));
namespace\__storeI64($l8 + 352, $l10);
namespace\__storeI64($l8 + 344, (namespace\__loadI64($l8 + 32)));
namespace\__storeI32($l8 + 336, (namespace\__loadI32($l8 + 24)));
namespace\f65($l8, ($l8 + 336) & 0xFFFFFFFF);
$l12 = (namespace\__loadI64($l8 + 16));
$l24 = (namespace\__loadI64($l8 + 8));
$l7 = (namespace\__loadI32($l8 + 4));
$l9 = (namespace\__loadI32($l8));
if ((($l10 < 1))) { goto B467; }
namespace\f64(($l8 + 336) & 0xFFFFFFFF);
B467:
F285::run(($l8 + 120) & 0xFFFFFFFF, $l1, $l2, 1223168);
if (((namespace\__loadI328U($l8 + 120)))) { goto B437; }
$l10 = 0;
namespace\__storeI64($l8 + 204, 0);
namespace\__storeI32($l8 + 200, 1098293);
namespace\__storeI64($l8 + 212, 0);
namespace\__storeI32($l8 + 220, 0);
$l17 = 0;
goto B436;
B438:
if ((((namespace\__loadI64($l8 + 456)) === 0))) { goto B484; }
namespace\f80((namespace\__loadI6432U($l8 + 440)));
B484:
if (($l16)) { goto B434; }
$t142 = namespace\__loadI32($l8 + 520);
$t143 = namespace\__loadI64($l8 + 528);
$t144 = namespace\__loadI64($l8 + 536);
F1896::run($t142, $t143, $t144);
$l6 = 1;
if ((($l12 !== 5))) { goto B498; }
$l6 = (int)(((namespace\f21($l14, 1050671, 5)) !== 0));
B498:
if ((($l11 < 1))) { goto B504; }
namespace\f64(($l8 + 544) & 0xFFFFFFFF);
B504:
$l10 = (namespace\__loadI64($l8 + 472));
if (($l6 | ((int)(($l10 === 0))))) { goto B435; }
F1898::run($l0, ($l8 + 464) & 0xFFFFFFFF, $l5);
$t150 = namespace\__loadI32($l8 + 464);
$t151 = namespace\__loadI64($l8 + 480);
F1752::run($t150, $l10, $t151);
goto B27;
B437:
$l10 = (namespace\__loadI64($l8 + 144));
namespace\__storeI64($l8 + 216, $l10);
$l17 = (namespace\__loadI64($l8 + 136));
namespace\__storeI64($l8 + 208, $l17);
namespace\__storeI64($l8 + 200, (namespace\__loadI64($l8 + 128)));
B436:
$l6 = 1;
$l1 = (int)(($l10 < -6917529027641081856));
if ((((($l1) ? (((($l10 >> 56) & 255)) & 31) : $l17) !== 6))) { goto B529; }
$t156 = namespace\__loadI32($l8 + 200);
$l6 = (int)(((namespace\f21(($l1) ? (($l8 + 200) & 0xFFFFFFFF) : $t156, 1056127, 6)) !== 0));
B529:
if ((($l10 < 1))) { goto B537; }
namespace\f64(($l8 + 200) & 0xFFFFFFFF);
B537:
namespace\__storeI64($l8 + 160, $l24);
namespace\__storeI32($l8 + 156, $l7);
namespace\__storeI32($l8 + 152, $l9);
namespace\__storeI64($l8 + 168, $l12);
F1753::run($l0, $l3, $l4, ($l8 + 544) & 0xFFFFFFFF, ($l8 + 152) & 0xFFFFFFFF, $l5, $l6);
if ((($l12 < 1))) { goto B547; }
namespace\f64(($l8 + 152) & 0xFFFFFFFF);
B547:
if ((($l11 < 1))) { goto B27; }
namespace\f64(($l8 + 544) & 0xFFFFFFFF);
goto B27;
B435:
namespace\__copy($__bloodpdfEngineM, $l0, ($l8 + 464) & 0xFFFFFFFF, 56);
goto B27;
B434:
$t161 = namespace\__loadI32($l8 + 464);
$t162 = namespace\__loadI64($l8 + 472);
$t163 = namespace\__loadI64($l8 + 480);
F1752::run($t161, $t162, $t163);
if ((($l12 === 9))) { goto B228; }
goto B227;
B229:
namespace\f48(2010205049, 135);
namespace\__trap();
B228:
if (((namespace\f21($l14, 1053511, 9)))) { goto B227; }
if ((($l11 < 1))) { goto B574; }
namespace\f64(($l8 + 544) & 0xFFFFFFFF);
B574:
$l6 = (namespace\__loadI32($l8 + 520));
$l10 = (namespace\__loadI64($l8 + 528));
if ((($l10 === 1))) { goto B581; }
$t171 = namespace\__loadI64($l8 + 536);
F1896::run($l6, $l10, $t171);
namespace\__fill($__bloodpdfEngineM, $l0, 0, 49);
goto B27;
B581:
namespace\__copy($__bloodpdfEngineM, $l0, $l6, 56);
$t172 = namespace\__loadI64($l8 + 536);
F1896::run($l6, 0, $t172);
goto B27;
B227:
if (($l18)) { goto B596; }
$l17 = 2;
$l13 = 0;
$l10 = (\is_int($v64 = $l12 + -4) ? $v64 : namespace\__add64($l12, -4));
if ((((6 ^ \PHP_INT_MIN) < ($l10 ^ \PHP_INT_MIN)))) { goto B602; }
$l9 = 0;
$l15 = 0;
$t175 = ($l10 & 0xFFFFFFFF);
if ($t175 === 0) { goto B610; } elseif ($t175 === 1) { goto B608; } elseif ($t175 === 2) { goto B609; } elseif ($t175 === 3) { goto B612; } elseif ($t175 === 4) { goto B601; } elseif ($t175 === 5) { goto B601; } elseif ($t175 === 6) { goto B611; } else { goto B610; }
B612:
if (((namespace\f21($l14, 1054347, 7)))) { goto B602; }
$l17 = 3;
$l15 = 1;
$l9 = 0;
$l13 = 1;
goto B601;
B611:
$l6 = (namespace\f21($l14, 1053797, 10));
$l17 = ($l6) ? 2 : 3;
$l9 = (int)(($l6 === 0));
$l15 = $l9;
$l13 = $l9;
goto B601;
B610:
$l15 = (int)(((namespace\f21($l14, 1060751, 4)) === 0));
$l13 = (int)(((namespace\f21($l14, 1054342, 4)) === 0));
$l9 = 0;
goto B601;
B609:
if (((namespace\f21($l14, 1054086, 6)))) { goto B602; }
$l9 = 1;
$l15 = 1;
goto B601;
B608:
if (((namespace\f21($l14, 1053808, 5)))) { goto B602; }
$l9 = 1;
$l15 = 0;
$l13 = 1;
goto B601;
B602:
$l9 = 0;
$l15 = 0;
B601:
$l12 = (namespace\__loadI64($l8 + 528));
if ((($l12 === $l17))) { goto B659; }
namespace\__fill($__bloodpdfEngineM, $l0, 0, 49);
$l1 = (namespace\__loadI32($l8 + 520));
goto B658;
B659:
$l1 = (namespace\__loadI32($l8 + 520));
namespace\__fill($__bloodpdfEngineM, ($l8 + 568) & 0xFFFFFFFF, 0, 48);
namespace\__storeI328($l8 + 616, 1);
$l10 = 1;
$l16 = ($l1 + 24) & 0xFFFFFFFF;
$l25 = (namespace\__loadF64($l16));
$l23 = $l25;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l6 = ($l16 + (namespace\__mul32((($l10 & 0xFFFFFFFF)), 56))) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l17 === $l10))) { goto B681; }
$l10 = (\is_int($v64 = $l10 + 1) ? $v64 : namespace\__add64($l10, 1));
$l22 = (namespace\__loadF64($l6));
$l7 = ($l6 + 56) & 0xFFFFFFFF;
$l6 = $l7;
if ((($l23 > $l22))) { continue 1; }
$l6 = $l7;
if ((($l22 != $l22))) { continue 1; }
break;
}
$l23 = (($l23 == $l22)) ? (\unpack('e', \pack('q', ((\unpack('q', \pack('e', $l22))[1]) & (\unpack('q', \pack('e', $l23))[1]))))[1]) : $l22;
continue 1;
B681:
break;
}
F1897::run(($l8 + 568) & 0xFFFFFFFF, $l1, ($l9) ? (($l23 - $l25) * (0.5)) : (0.0), 0.0);
if ((($l15 === 0))) { goto B704; }
$l6 = ($l1 + 56) & 0xFFFFFFFF;
if ((($l9 === 0))) { goto B709; }
$t196 = namespace\__loadF64($l1 + 40);
$t197 = namespace\__loadF64((($l1 + 88) & 0xFFFFFFFF));
$l22 = ($l5 * (0.06)) + ($t196 + $t197);
$t198 = namespace\__loadF64((($l1 + 80) & 0xFFFFFFFF));
$l25 = ($l23 - $t198) * (0.5);
goto B708;
B709:
$t199 = namespace\__loadF64((($l1 + 88) & 0xFFFFFFFF));
$l22 = ($l5 * (0.04)) + $t199;
$l25 = (namespace\__loadF64($l1 + 40)) + ($l5 * (-0.2));
if ((($l22 > $l25))) { goto B719; }
if ((($l25 != $l25))) { goto B719; }
if ((($l22 == $l25))) { goto B728; }
$l22 = $l25;
goto B719;
B728:
$l22 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l25))[1]) & (\unpack('q', \pack('e', $l22))[1]))))[1];
B719:
$l25 = (namespace\__loadF64($l1 + 24));
B708:
F1897::run(($l8 + 568) & 0xFFFFFFFF, $l6, $l25, $l22);
B704:
if ((($l13 === 0))) { goto B741; }
$l6 = ($l1 + (namespace\__mul32((($l17 & 0xFFFFFFFF)), 56))) & 0xFFFFFFFF;
$l7 = ($l6 + 4294967240) & 0xFFFFFFFF;
if ((($l9 === 0))) { goto B747; }
$t207 = namespace\__loadF64($l1 + 32);
$t208 = namespace\__loadF64((($l6 + 4294967280) & 0xFFFFFFFF));
$l22 = ($l5 * (0.06)) + ($t207 + $t208);
$t209 = namespace\__loadF64((($l6 + 4294967264) & 0xFFFFFFFF));
$l23 = ($l23 - $t209) * (0.5);
goto B746;
B747:
$t210 = namespace\__loadF64((($l6 + 4294967280) & 0xFFFFFFFF));
$l22 = ($l5 * (0.04)) + $t210;
$l23 = (namespace\__loadF64($l1 + 32)) + ($l5 * (-0.08));
if ((($l22 > $l23))) { goto B757; }
if ((($l23 != $l23))) { goto B757; }
if ((($l22 == $l23))) { goto B766; }
$l22 = $l23;
goto B757;
B766:
$l22 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l23))[1]) & (\unpack('q', \pack('e', $l22))[1]))))[1];
B757:
$l23 = (namespace\__loadF64($l1 + 24));
B746:
F1897::run(($l8 + 568) & 0xFFFFFFFF, $l7, $l23, -$l22);
B741:
$t216 = namespace\__loadF64($l8 + 592);
namespace\__storeF64($l8 + 592, ($l5 * (0.05)) + $t216);
namespace\__copy($__bloodpdfEngineM, $l0, ($l8 + 568) & 0xFFFFFFFF, 56);
B658:
$t217 = namespace\__loadI64($l8 + 536);
F1896::run($l1, $l12, $t217);
if ((($l11 < 1))) { goto B27; }
namespace\f64(($l8 + 544) & 0xFFFFFFFF);
goto B27;
B596:
$l10 = (namespace\__loadI64($l8 + 528));
if ((($l10 === 2))) { goto B790; }
$t221 = namespace\__loadI32($l8 + 520);
$t222 = namespace\__loadI64($l8 + 536);
F1896::run($t221, $l10, $t222);
if ((($l11 < 1))) { goto B798; }
namespace\f64(($l8 + 544) & 0xFFFFFFFF);
B798:
namespace\__fill($__bloodpdfEngineM, $l0, 0, 49);
goto B27;
B790:
$l7 = 0;
if ((($l12 !== 5))) { goto B807; }
$l7 = (int)(((namespace\f21($l14, 1050894, 5)) === 0));
B807:
if ((($l11 < 1))) { goto B813; }
namespace\f64(($l8 + 544) & 0xFFFFFFFF);
B813:
$l6 = (namespace\__loadI32($l8 + 520));
if ((($l7 === 0))) { goto B820; }
F1898::run(($l8 + 280) & 0xFFFFFFFF, $l6, $l5);
namespace\__fill($__bloodpdfEngineM, ($l8 + 224) & 0xFFFFFFFF, 0, 48);
namespace\__storeI328($l8 + 272, 1);
$t229 = namespace\__loadF64((($l6 + 80) & 0xFFFFFFFF));
F1897::run(($l8 + 224) & 0xFFFFFFFF, ($l8 + 280) & 0xFFFFFFFF, $t229, 0.0);
$l22 = (namespace\__loadF64($l8 + 320));
$l5 = (namespace\__loadF64($l8 + 312));
$t232 = namespace\__loadI32($l8 + 280);
$t233 = namespace\__loadI64($l8 + 288);
$t234 = namespace\__loadI64($l8 + 296);
F1752::run($t232, $t233, $t234);
$t235 = namespace\__loadF64((($l6 + 96) & 0xFFFFFFFF));
F1897::run(($l8 + 224) & 0xFFFFFFFF, ($l6 + 56) & 0xFFFFFFFF, 0.0, ((($l5 + $l22) * (0.45)) - $l5) - $t235);
$t236 = namespace\__loadI64($l8 + 536);
F1896::run($l6, 2, $t236);
namespace\__copy($__bloodpdfEngineM, $l0, ($l8 + 224) & 0xFFFFFFFF, 56);
goto B27;
B820:
namespace\__fill($__bloodpdfEngineM, ($l8 + 568) & 0xFFFFFFFF, 0, 48);
namespace\__storeI328($l8 + 616, 1);
$l7 = ($l6 + 56) & 0xFFFFFFFF;
$l23 = (namespace\__loadF64($l6 + 24));
$l25 = $l23;
$l22 = (namespace\__loadF64((($l6 + 80) & 0xFFFFFFFF)));
if ((($l23 > $l22))) { goto B849; }
$l25 = $l23;
if ((($l22 != $l22))) { goto B849; }
$l25 = $l22;
if ((($l23 != $l22))) { goto B849; }
$l25 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l22))[1]) & (\unpack('q', \pack('e', $l23))[1]))))[1];
B849:
$l25 = ($l5 * (0.28)) + $l25;
$t242 = namespace\__loadF64($l6 + 40);
$t243 = ($l25 - $l23) * (0.5);
$l23 = $l5 * (0.09);
F1897::run(($l8 + 568) & 0xFFFFFFFF, $l6, $t243, (-$t242) - $l23);
$t244 = namespace\__loadF64((($l6 + 88) & 0xFFFFFFFF));
F1897::run(($l8 + 568) & 0xFFFFFFFF, $l7, ($l25 - $l22) * (0.5), $l23 + $t244);
F1899::run(($l8 + 568) & 0xFFFFFFFF, $l5 * (0.04), 0.0, $l25 + ($l5 * (-0.08)), $l5 * (0.065));
namespace\__storeF64($l8 + 592, $l25);
namespace\__copy($__bloodpdfEngineM, $l0, ($l8 + 568) & 0xFFFFFFFF, 56);
$t245 = namespace\__loadI64($l8 + 536);
F1896::run($l6, 2, $t245);
goto B27;
B226:
F526::run(($l8 + 72) & 0xFFFFFFFF, $l1, $l6);
$l17 = (namespace\__loadI64($l8 + 88));
namespace\__storeI64($l8 + 376, $l17);
$l24 = (namespace\__loadI64($l8 + 80));
namespace\__storeI64($l8 + 368, $l24);
namespace\__storeI64($l8 + 360, (namespace\__loadI64($l8 + 72)));
$l26 = (namespace\__loadI64($l7));
$l24 = (($l17 < -6917529027641081856)) ? (((($l17 >> 56) & 255)) & 31) : $l24;
if ((!(($l26 ^ \PHP_INT_MIN) < ($l24 ^ \PHP_INT_MIN)))) { goto B885; }
if ((($l17 < 1))) { goto B891; }
namespace\f64(($l8 + 360) & 0xFFFFFFFF);
B891:
if ((((namespace\__loadI64($l8 + 456)) === 0))) { goto B896; }
namespace\f80((namespace\__loadI6432U($l8 + 440)));
B896:
$t255 = namespace\__loadI32($l8 + 464);
$t256 = namespace\__loadI64($l8 + 472);
$t257 = namespace\__loadI64($l8 + 480);
F1752::run($t255, $t256, $t257);
$t258 = namespace\__loadI32($l8 + 520);
$t259 = namespace\__loadI64($l8 + 528);
$t260 = namespace\__loadI64($l8 + 536);
F1896::run($t258, $t259, $t260);
if ((($l11 < 1))) { goto B911; }
namespace\f64(($l8 + 544) & 0xFFFFFFFF);
B911:
namespace\__fill($__bloodpdfEngineM, $l0, 0, 49);
goto B27;
B885:
namespace\__storeI64($l7, (\is_int($v64 = $l26 - $l24) ? $v64 : namespace\__sub64($l26, $l24)));
if (($l19)) { goto B922; }
namespace\f65(($l8 + 48) & 0xFFFFFFFF, ($l8 + 360) & 0xFFFFFFFF);
$l17 = (namespace\__loadI64($l8 + 64));
namespace\__storeI64($l8 + 192, $l17);
$l24 = (namespace\__loadI64($l8 + 56));
namespace\__storeI64($l8 + 184, $l24);
namespace\__storeI64($l8 + 176, (namespace\__loadI64($l8 + 48)));
if ((((namespace\__loadI64($l8 + 376)) >= 1))) { goto B921; }
goto B920;
B922:
$l26 = (namespace\__loadI64($l8 + 448));
$l24 = (\is_int($v64 = $l26 + $l24) ? $v64 : namespace\__add64($l26, $l24));
if (((($l24 ^ \PHP_INT_MIN) < ($l26 ^ \PHP_INT_MIN)))) { goto B939; }
if ((!((4096 ^ \PHP_INT_MIN) < ($l24 ^ \PHP_INT_MIN)))) { goto B945; }
if ((($l17 < 1))) { goto B948; }
namespace\f64(($l8 + 360) & 0xFFFFFFFF);
B948:
if ((((namespace\__loadI64($l8 + 456)) === 0))) { goto B953; }
namespace\f80((namespace\__loadI6432U($l8 + 440)));
B953:
$t275 = namespace\__loadI32($l8 + 464);
$t276 = namespace\__loadI64($l8 + 472);
$t277 = namespace\__loadI64($l8 + 480);
F1752::run($t275, $t276, $t277);
$t278 = namespace\__loadI32($l8 + 520);
$t279 = namespace\__loadI64($l8 + 528);
$t280 = namespace\__loadI64($l8 + 536);
F1896::run($t278, $t279, $t280);
if ((($l11 < 1))) { goto B968; }
namespace\f64(($l8 + 544) & 0xFFFFFFFF);
B968:
namespace\__fill($__bloodpdfEngineM, $l0, 0, 49);
goto B27;
B945:
namespace\f180(($l8 + 440) & 0xFFFFFFFF, ($l8 + 360) & 0xFFFFFFFF);
if ((((namespace\__loadI64($l8 + 376)) < 1))) { goto B225; }
namespace\f64(($l8 + 360) & 0xFFFFFFFF);
goto B225;
B939:
namespace\f45(2010205049, 296);
namespace\__trap();
B921:
namespace\f64(($l8 + 360) & 0xFFFFFFFF);
B920:
$l24 = (($l17 < -6917529027641081856)) ? (((($l17 >> 56) & 255)) & 31) : $l24;
if ((($l17 < 1))) { goto B989; }
namespace\f64(($l8 + 176) & 0xFFFFFFFF);
B989:
if ((($l24 === 0))) { goto B225; }
if ((((namespace\__loadI64($l8 + 456)) === 0))) { goto B996; }
namespace\f80((namespace\__loadI6432U($l8 + 440)));
B996:
$t289 = namespace\__loadI32($l8 + 464);
$t290 = namespace\__loadI64($l8 + 472);
$t291 = namespace\__loadI64($l8 + 480);
F1752::run($t289, $t290, $t291);
$t292 = namespace\__loadI32($l8 + 520);
$t293 = namespace\__loadI64($l8 + 528);
$t294 = namespace\__loadI64($l8 + 536);
F1896::run($t292, $t293, $t294);
if ((($l11 < 1))) { goto B1011; }
namespace\f64(($l8 + 544) & 0xFFFFFFFF);
B1011:
namespace\__fill($__bloodpdfEngineM, $l0, 0, 49);
goto B27;
B225:
$l6 = (namespace\__loadI32($l9 + 8));
continue 1;
}
B27:
$__bloodpdfEngineG0 = ($l8 + 624) & 0xFFFFFFFF;
}
}
