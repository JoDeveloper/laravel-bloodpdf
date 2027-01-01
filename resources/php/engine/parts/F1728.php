<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1728 {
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
F873::run(($l8 + 96) & 0xFFFFFFFF, $l1, $l2);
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
if ((((namespace\__loadI32($l14)) === 1752457581))) { goto B99; }
$l16 = (int)(((namespace\__loadI32($l14)) !== 2003792493));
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
if ((((namespace\f21($l14, 1053481, 10)) === 0))) { goto B61; }
goto B63;
B73:
$l9 = 1;
$l18 = 0;
$l16 = (int)(((namespace\f21($l14, 1050657, 5)) !== 0));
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
if (((namespace\f21($l14, 1060002, 5)))) { goto B169; }
goto B164;
B170:
if (((namespace\f21($l14, 1053195, 9)))) { goto B165; }
$l19 = 0;
$l18 = 1;
goto B164;
B169:
$l16 = 1;
if ((((namespace\f21($l14, 1050880, 5)) === 0))) { goto B61; }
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
namespace\f97(($l8 + 440) & 0xFFFFFFFF, 16);
$l20 = ($l6 + 1) & 0xFFFFFFFF;
$l6 = (namespace\__loadI32((((((namespace\__loadI32($l1 + 144)) + ((($l2 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 4) & 0xFFFFFFFF)));
$l21 = \unpack('q', \pack('e', $l5))[1];
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l6 === 4294967295))) { goto B230; }
$l15 = (namespace\__loadI32($l7 + 8));
if (($l15)) { goto B233; }
if ((((namespace\__loadI64($l8 + 456)) === 0))) { goto B238; }
namespace\f85((namespace\__loadI6432U($l8 + 440)));
B238:
$t52 = namespace\__loadI32($l8 + 464);
$t53 = namespace\__loadI64($l8 + 472);
$t54 = namespace\__loadI64($l8 + 480);
F1729::run($t52, $t53, $t54);
$t55 = namespace\__loadI32($l8 + 520);
$t56 = namespace\__loadI64($l8 + 528);
$t57 = namespace\__loadI64($l8 + 536);
F1879::run($t55, $t56, $t57);
if ((($l11 < 1))) { goto B253; }
namespace\f64(($l8 + 544) & 0xFFFFFFFF);
B253:
namespace\__fill($__bloodpdfEngineM, $l0, 0, 49);
goto B27;
B233:
$l17 = $l6;
if ((!(($l17 ^ \PHP_INT_MIN) < ($l10 ^ \PHP_INT_MIN)))) { goto B229; }
$l9 = ((namespace\__loadI32($l1 + 144)) + ((($l6 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l13 = (namespace\__loadI328U((($l9 + 26) & 0xFFFFFFFF)));
if ((($l13 !== 1))) { goto B264; }
if ((($l12 !== 9))) { goto B271; }
if (((namespace\f21($l14, 1053195, 9)))) { goto B271; }
if ((((namespace\__loadI64($l8 + 528)) === 0))) { goto B271; }
if (((F483::run($l1, $l6, 1225392)) & 1)) { goto B280; }
if (((((F483::run($l1, $l6, 1225440)) & 1) === 0))) { goto B271; }
B280:
$l6 = 4294967295;
if ((!(($l17 ^ \PHP_INT_MIN) < ($l10 ^ \PHP_INT_MIN)))) { goto B289; }
$l6 = (namespace\__loadI32((($l9 + 8) & 0xFFFFFFFF)));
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
if (((namespace\f21($l14, 1050880, 5)))) { goto B303; }
if ((($l17 === 0))) { goto B303; }
goto B301;
B305:
if ((((namespace\__loadI64($l8 + 456)) === 0))) { goto B324; }
namespace\f85((namespace\__loadI6432U($l8 + 440)));
B324:
$t85 = namespace\__loadI32($l8 + 464);
$t86 = namespace\__loadI64($l8 + 472);
$t87 = namespace\__loadI64($l8 + 480);
F1729::run($t85, $t86, $t87);
$t88 = namespace\__loadI32($l8 + 520);
$t89 = namespace\__loadI64($l8 + 528);
$t90 = namespace\__loadI64($l8 + 536);
F1879::run($t88, $t89, $t90);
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
$l15 = (int)(((namespace\f21($l14, 1060002, 5)) === 0));
goto B300;
B302:
$l23 = 0.7;
if ((($l12 !== 5))) { goto B299; }
B301:
$l15 = 1;
B300:
$l13 = (namespace\f21($l14, 1060002, 5));
$l22 = $l5;
if ((($l15 === 0))) { goto B298; }
$l23 = ($l13) ? (0.7) : (0.91);
B299:
$l22 = $l5;
$l23 = $l5 * $l23;
$l23 = (($l23 > (4.0))) ? $l23 : (4.0);
if ((($l5 < $l23))) { goto B298; }
$l22 = $l5;
if ((($l23 != $l23))) { goto B298; }
if ((($l5 == $l23))) { goto B378; }
$l22 = $l23;
goto B298;
B378:
$l22 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l23))[1]) | $l21)))[1];
B298:
F1728::run(($l8 + 384) & 0xFFFFFFFF, $l1, $l6, $l3, $l4, $l22, $l20, $l7);
if (((namespace\__loadI328U($l8 + 432)))) { goto B387; }
$t103 = namespace\__loadI32($l8 + 384);
$t104 = namespace\__loadI64($l8 + 392);
$t105 = namespace\__loadI64($l8 + 400);
F1729::run($t103, $t104, $t105);
if ((((namespace\__loadI64($l8 + 456)) === 0))) { goto B395; }
namespace\f85((namespace\__loadI6432U($l8 + 440)));
B395:
$t109 = namespace\__loadI32($l8 + 464);
$t110 = namespace\__loadI64($l8 + 472);
$t111 = namespace\__loadI64($l8 + 480);
F1729::run($t109, $t110, $t111);
$t112 = namespace\__loadI32($l8 + 520);
$t113 = namespace\__loadI64($l8 + 536);
F1879::run($t112, $l17, $t113);
if ((($l11 < 1))) { goto B409; }
namespace\f64(($l8 + 544) & 0xFFFFFFFF);
B409:
namespace\__fill($__bloodpdfEngineM, $l0, 0, 49);
goto B27;
B387:
if (($l16)) { goto B417; }
$t116 = namespace\__loadF64($l8 + 488);
F1880::run(($l8 + 464) & 0xFFFFFFFF, ($l8 + 384) & 0xFFFFFFFF, $t116, 0.0);
$t117 = namespace\__loadI32($l8 + 384);
$t118 = namespace\__loadI64($l8 + 392);
$t119 = namespace\__loadI64($l8 + 400);
F1729::run($t117, $t118, $t119);
goto B225;
B417:
$t120 = namespace\f74(($l8 + 520) & 0xFFFFFFFF, 56, 4020410099);
namespace\__copy($__bloodpdfEngineM, $t120, ($l8 + 384) & 0xFFFFFFFF, 56);
goto B225;
B264:
namespace\__storeI32($l7 + 8, ($l15 + 4294967295) & 0xFFFFFFFF);
if ((($l13 === 2))) { goto B226; }
goto B225;
B230:
if ((($l19 === 0))) { goto B441; }
$t123 = namespace\__loadI32($l8 + 464);
$t124 = namespace\__loadI64($l8 + 472);
$t125 = namespace\__loadI64($l8 + 480);
F1729::run($t123, $t124, $t125);
$t126 = namespace\__loadI32($l8 + 520);
$t127 = namespace\__loadI64($l8 + 528);
$t128 = namespace\__loadI64($l8 + 536);
F1879::run($t126, $t127, $t128);
F264::run(($l8 + 24) & 0xFFFFFFFF, ($l8 + 440) & 0xFFFFFFFF);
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
if ((($l10 < 1))) { goto B470; }
namespace\f64(($l8 + 336) & 0xFFFFFFFF);
B470:
F666::run(($l8 + 120) & 0xFFFFFFFF, $l1, $l2, 1225368);
if (((namespace\__loadI328U($l8 + 120)))) { goto B440; }
$l10 = 0;
namespace\__storeI64($l8 + 204, 0);
namespace\__storeI32($l8 + 200, 1097352);
namespace\__storeI64($l8 + 212, 0);
namespace\__storeI32($l8 + 220, 0);
$l17 = 0;
goto B439;
B441:
if ((((namespace\__loadI64($l8 + 456)) === 0))) { goto B487; }
namespace\f85((namespace\__loadI6432U($l8 + 440)));
B487:
if (($l16)) { goto B437; }
$t143 = namespace\__loadI32($l8 + 520);
$t144 = namespace\__loadI64($l8 + 528);
$t145 = namespace\__loadI64($l8 + 536);
F1879::run($t143, $t144, $t145);
$l6 = 1;
if ((($l12 !== 5))) { goto B501; }
$l6 = (int)(((namespace\f21($l14, 1050657, 5)) !== 0));
B501:
if ((($l11 < 1))) { goto B507; }
namespace\f64(($l8 + 544) & 0xFFFFFFFF);
B507:
$l10 = (namespace\__loadI64($l8 + 472));
if (($l6 | ((int)(($l10 === 0))))) { goto B438; }
F1881::run($l0, ($l8 + 464) & 0xFFFFFFFF, $l5);
$t151 = namespace\__loadI32($l8 + 464);
$t152 = namespace\__loadI64($l8 + 480);
F1729::run($t151, $l10, $t152);
goto B27;
B440:
$l10 = (namespace\__loadI64($l8 + 144));
namespace\__storeI64($l8 + 216, $l10);
$l17 = (namespace\__loadI64($l8 + 136));
namespace\__storeI64($l8 + 208, $l17);
namespace\__storeI64($l8 + 200, (namespace\__loadI64($l8 + 128)));
B439:
$l6 = 1;
$l1 = (int)(($l10 < -6917529027641081856));
if ((((($l1) ? (((($l10 >> 56) & 255)) & 31) : $l17) !== 6))) { goto B532; }
$t157 = namespace\__loadI32($l8 + 200);
$l6 = (int)(((namespace\f21(($l1) ? (($l8 + 200) & 0xFFFFFFFF) : $t157, 1055763, 6)) !== 0));
B532:
if ((($l10 < 1))) { goto B540; }
namespace\f64(($l8 + 200) & 0xFFFFFFFF);
B540:
namespace\__storeI64($l8 + 160, $l24);
namespace\__storeI32($l8 + 156, $l7);
namespace\__storeI32($l8 + 152, $l9);
namespace\__storeI64($l8 + 168, $l12);
F1730::run($l0, $l3, $l4, ($l8 + 544) & 0xFFFFFFFF, ($l8 + 152) & 0xFFFFFFFF, $l5, $l6);
if ((($l12 < 1))) { goto B550; }
namespace\f64(($l8 + 152) & 0xFFFFFFFF);
B550:
if ((($l11 < 1))) { goto B27; }
namespace\f64(($l8 + 544) & 0xFFFFFFFF);
goto B27;
B438:
namespace\__copy($__bloodpdfEngineM, $l0, ($l8 + 464) & 0xFFFFFFFF, 56);
goto B27;
B437:
$t162 = namespace\__loadI32($l8 + 464);
$t163 = namespace\__loadI64($l8 + 472);
$t164 = namespace\__loadI64($l8 + 480);
F1729::run($t162, $t163, $t164);
if ((($l12 === 9))) { goto B228; }
goto B227;
B229:
namespace\f48(2010205049, 135);
namespace\__trap();
B228:
if (((namespace\f21($l14, 1053195, 9)))) { goto B227; }
if ((($l11 < 1))) { goto B577; }
namespace\f64(($l8 + 544) & 0xFFFFFFFF);
B577:
$l6 = (namespace\__loadI32($l8 + 520));
$l10 = (namespace\__loadI64($l8 + 528));
if ((($l10 === 1))) { goto B584; }
$t172 = namespace\__loadI64($l8 + 536);
F1879::run($l6, $l10, $t172);
namespace\__fill($__bloodpdfEngineM, $l0, 0, 49);
goto B27;
B584:
namespace\__copy($__bloodpdfEngineM, $l0, $l6, 56);
$t173 = namespace\__loadI64($l8 + 536);
F1879::run($l6, 0, $t173);
goto B27;
B227:
if (($l18)) { goto B599; }
$l17 = 2;
$l13 = 0;
$l10 = (\is_int($v64 = $l12 + -4) ? $v64 : namespace\__add64($l12, -4));
if ((!((6 ^ \PHP_INT_MIN) < ($l10 ^ \PHP_INT_MIN)))) { goto B605; }
$l9 = 0;
$l15 = 0;
goto B604;
B605:
$l9 = 0;
$l15 = 0;
$t176 = ($l10 & 0xFFFFFFFF);
if ($t176 === 0) { goto B619; } elseif ($t176 === 1) { goto B617; } elseif ($t176 === 2) { goto B618; } elseif ($t176 === 3) { goto B616; } elseif ($t176 === 4) { goto B604; } elseif ($t176 === 5) { goto B604; } elseif ($t176 === 6) { goto B620; } else { goto B619; }
B620:
$l9 = 0;
$l15 = 0;
if (((namespace\f21($l14, 1053481, 10)))) { goto B604; }
$l9 = 1;
goto B615;
B619:
$l6 = (namespace\__loadI32($l14));
$l13 = (int)(($l6 === 1886745453));
$l15 = (int)(($l6 === 1651864429));
$l9 = 0;
goto B604;
B618:
$l9 = (int)(((namespace\f21($l14, 1053770, 6)) === 0));
$l15 = $l9;
goto B604;
B617:
$l15 = 0;
$l9 = (int)(((namespace\f21($l14, 1053492, 5)) === 0));
$l13 = $l9;
goto B604;
B616:
$l9 = 0;
$l15 = 0;
$l13 = 0;
if (((namespace\f21($l14, 1054026, 7)))) { goto B604; }
B615:
$l17 = 3;
$l15 = 1;
$l13 = 1;
B604:
$l12 = (namespace\__loadI64($l8 + 528));
if ((($l12 === $l17))) { goto B662; }
namespace\__fill($__bloodpdfEngineM, $l0, 0, 49);
$l1 = (namespace\__loadI32($l8 + 520));
goto B661;
B662:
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
if ((($l17 === $l10))) { goto B684; }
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
B684:
break;
}
F1880::run(($l8 + 568) & 0xFFFFFFFF, $l1, ($l9) ? (($l23 - $l25) * (0.5)) : (0.0), 0.0);
if ((($l15 === 0))) { goto B707; }
$l6 = ($l1 + 56) & 0xFFFFFFFF;
if ((($l9 === 0))) { goto B712; }
$t195 = namespace\__loadF64($l1 + 40);
$t196 = namespace\__loadF64((($l1 + 88) & 0xFFFFFFFF));
$l22 = ($l5 * (0.06)) + ($t195 + $t196);
$t197 = namespace\__loadF64((($l1 + 80) & 0xFFFFFFFF));
$l25 = ($l23 - $t197) * (0.5);
goto B711;
B712:
$t198 = namespace\__loadF64((($l1 + 88) & 0xFFFFFFFF));
$l22 = ($l5 * (0.04)) + $t198;
$l25 = (namespace\__loadF64($l1 + 40)) + ($l5 * (-0.2));
if ((($l22 > $l25))) { goto B722; }
if ((($l25 != $l25))) { goto B722; }
if ((($l22 == $l25))) { goto B731; }
$l22 = $l25;
goto B722;
B731:
$l22 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l25))[1]) & (\unpack('q', \pack('e', $l22))[1]))))[1];
B722:
$l25 = (namespace\__loadF64($l1 + 24));
B711:
F1880::run(($l8 + 568) & 0xFFFFFFFF, $l6, $l25, $l22);
B707:
if ((($l13 === 0))) { goto B744; }
$l6 = ($l1 + (namespace\__mul32((($l17 & 0xFFFFFFFF)), 56))) & 0xFFFFFFFF;
$l7 = ($l6 + 4294967240) & 0xFFFFFFFF;
if ((($l9 === 0))) { goto B750; }
$t206 = namespace\__loadF64($l1 + 32);
$t207 = namespace\__loadF64((($l6 + 4294967280) & 0xFFFFFFFF));
$l22 = ($l5 * (0.06)) + ($t206 + $t207);
$t208 = namespace\__loadF64((($l6 + 4294967264) & 0xFFFFFFFF));
$l23 = ($l23 - $t208) * (0.5);
goto B749;
B750:
$t209 = namespace\__loadF64((($l6 + 4294967280) & 0xFFFFFFFF));
$l22 = ($l5 * (0.04)) + $t209;
$l23 = (namespace\__loadF64($l1 + 32)) + ($l5 * (-0.08));
if ((($l22 > $l23))) { goto B760; }
if ((($l23 != $l23))) { goto B760; }
if ((($l22 == $l23))) { goto B769; }
$l22 = $l23;
goto B760;
B769:
$l22 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l23))[1]) & (\unpack('q', \pack('e', $l22))[1]))))[1];
B760:
$l23 = (namespace\__loadF64($l1 + 24));
B749:
F1880::run(($l8 + 568) & 0xFFFFFFFF, $l7, $l23, -$l22);
B744:
$t215 = namespace\__loadF64($l8 + 592);
namespace\__storeF64($l8 + 592, ($l5 * (0.05)) + $t215);
namespace\__copy($__bloodpdfEngineM, $l0, ($l8 + 568) & 0xFFFFFFFF, 56);
B661:
$t216 = namespace\__loadI64($l8 + 536);
F1879::run($l1, $l12, $t216);
if ((($l11 < 1))) { goto B27; }
namespace\f64(($l8 + 544) & 0xFFFFFFFF);
goto B27;
B599:
$l10 = (namespace\__loadI64($l8 + 528));
if ((($l10 === 2))) { goto B793; }
$t220 = namespace\__loadI32($l8 + 520);
$t221 = namespace\__loadI64($l8 + 536);
F1879::run($t220, $l10, $t221);
if ((($l11 < 1))) { goto B801; }
namespace\f64(($l8 + 544) & 0xFFFFFFFF);
B801:
namespace\__fill($__bloodpdfEngineM, $l0, 0, 49);
goto B27;
B793:
$l7 = 0;
if ((($l12 !== 5))) { goto B810; }
$l7 = (int)(((namespace\f21($l14, 1050880, 5)) === 0));
B810:
if ((($l11 < 1))) { goto B816; }
namespace\f64(($l8 + 544) & 0xFFFFFFFF);
B816:
$l6 = (namespace\__loadI32($l8 + 520));
if ((($l7 === 0))) { goto B823; }
F1881::run(($l8 + 280) & 0xFFFFFFFF, $l6, $l5);
namespace\__fill($__bloodpdfEngineM, ($l8 + 224) & 0xFFFFFFFF, 0, 48);
namespace\__storeI328($l8 + 272, 1);
$t228 = namespace\__loadF64((($l6 + 80) & 0xFFFFFFFF));
F1880::run(($l8 + 224) & 0xFFFFFFFF, ($l8 + 280) & 0xFFFFFFFF, $t228, 0.0);
$l22 = (namespace\__loadF64($l8 + 320));
$l5 = (namespace\__loadF64($l8 + 312));
$t231 = namespace\__loadI32($l8 + 280);
$t232 = namespace\__loadI64($l8 + 288);
$t233 = namespace\__loadI64($l8 + 296);
F1729::run($t231, $t232, $t233);
$t234 = namespace\__loadF64((($l6 + 96) & 0xFFFFFFFF));
F1880::run(($l8 + 224) & 0xFFFFFFFF, ($l6 + 56) & 0xFFFFFFFF, 0.0, ((($l5 + $l22) * (0.45)) - $l5) - $t234);
$t235 = namespace\__loadI64($l8 + 536);
F1879::run($l6, 2, $t235);
namespace\__copy($__bloodpdfEngineM, $l0, ($l8 + 224) & 0xFFFFFFFF, 56);
goto B27;
B823:
namespace\__fill($__bloodpdfEngineM, ($l8 + 568) & 0xFFFFFFFF, 0, 48);
namespace\__storeI328($l8 + 616, 1);
$l7 = ($l6 + 56) & 0xFFFFFFFF;
$l23 = (namespace\__loadF64($l6 + 24));
$l25 = $l23;
$l22 = (namespace\__loadF64((($l6 + 80) & 0xFFFFFFFF)));
if ((($l23 > $l22))) { goto B852; }
$l25 = $l23;
if ((($l22 != $l22))) { goto B852; }
$l25 = $l22;
if ((($l23 != $l22))) { goto B852; }
$l25 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l22))[1]) & (\unpack('q', \pack('e', $l23))[1]))))[1];
B852:
$l25 = ($l5 * (0.28)) + $l25;
$t241 = namespace\__loadF64($l6 + 40);
$t242 = ($l25 - $l23) * (0.5);
$l23 = $l5 * (0.09);
F1880::run(($l8 + 568) & 0xFFFFFFFF, $l6, $t242, (-$t241) - $l23);
$t243 = namespace\__loadF64((($l6 + 88) & 0xFFFFFFFF));
F1880::run(($l8 + 568) & 0xFFFFFFFF, $l7, ($l25 - $l22) * (0.5), $l23 + $t243);
F1882::run(($l8 + 568) & 0xFFFFFFFF, $l5 * (0.04), 0.0, $l25 + ($l5 * (-0.08)), $l5 * (0.065));
namespace\__storeF64($l8 + 592, $l25);
namespace\__copy($__bloodpdfEngineM, $l0, ($l8 + 568) & 0xFFFFFFFF, 56);
$t244 = namespace\__loadI64($l8 + 536);
F1879::run($l6, 2, $t244);
goto B27;
B226:
F471::run(($l8 + 72) & 0xFFFFFFFF, $l1, $l6);
$l17 = (namespace\__loadI64($l8 + 88));
namespace\__storeI64($l8 + 376, $l17);
$l24 = (namespace\__loadI64($l8 + 80));
namespace\__storeI64($l8 + 368, $l24);
namespace\__storeI64($l8 + 360, (namespace\__loadI64($l8 + 72)));
$l26 = (namespace\__loadI64($l7));
$l24 = (($l17 < -6917529027641081856)) ? (((($l17 >> 56) & 255)) & 31) : $l24;
if ((!(($l26 ^ \PHP_INT_MIN) < ($l24 ^ \PHP_INT_MIN)))) { goto B888; }
if ((($l17 < 1))) { goto B894; }
namespace\f64(($l8 + 360) & 0xFFFFFFFF);
B894:
if ((((namespace\__loadI64($l8 + 456)) === 0))) { goto B899; }
namespace\f85((namespace\__loadI6432U($l8 + 440)));
B899:
$t254 = namespace\__loadI32($l8 + 464);
$t255 = namespace\__loadI64($l8 + 472);
$t256 = namespace\__loadI64($l8 + 480);
F1729::run($t254, $t255, $t256);
$t257 = namespace\__loadI32($l8 + 520);
$t258 = namespace\__loadI64($l8 + 528);
$t259 = namespace\__loadI64($l8 + 536);
F1879::run($t257, $t258, $t259);
if ((($l11 < 1))) { goto B914; }
namespace\f64(($l8 + 544) & 0xFFFFFFFF);
B914:
namespace\__fill($__bloodpdfEngineM, $l0, 0, 49);
goto B27;
B888:
namespace\__storeI64($l7, (\is_int($v64 = $l26 - $l24) ? $v64 : namespace\__sub64($l26, $l24)));
if (($l19)) { goto B925; }
namespace\f65(($l8 + 48) & 0xFFFFFFFF, ($l8 + 360) & 0xFFFFFFFF);
$l17 = (namespace\__loadI64($l8 + 64));
namespace\__storeI64($l8 + 192, $l17);
$l24 = (namespace\__loadI64($l8 + 56));
namespace\__storeI64($l8 + 184, $l24);
namespace\__storeI64($l8 + 176, (namespace\__loadI64($l8 + 48)));
if ((((namespace\__loadI64($l8 + 376)) >= 1))) { goto B924; }
goto B923;
B925:
$l26 = (namespace\__loadI64($l8 + 448));
$l24 = (\is_int($v64 = $l26 + $l24) ? $v64 : namespace\__add64($l26, $l24));
if (((($l24 ^ \PHP_INT_MIN) < ($l26 ^ \PHP_INT_MIN)))) { goto B942; }
if ((!((4096 ^ \PHP_INT_MIN) < ($l24 ^ \PHP_INT_MIN)))) { goto B948; }
if ((($l17 < 1))) { goto B951; }
namespace\f64(($l8 + 360) & 0xFFFFFFFF);
B951:
if ((((namespace\__loadI64($l8 + 456)) === 0))) { goto B956; }
namespace\f85((namespace\__loadI6432U($l8 + 440)));
B956:
$t274 = namespace\__loadI32($l8 + 464);
$t275 = namespace\__loadI64($l8 + 472);
$t276 = namespace\__loadI64($l8 + 480);
F1729::run($t274, $t275, $t276);
$t277 = namespace\__loadI32($l8 + 520);
$t278 = namespace\__loadI64($l8 + 528);
$t279 = namespace\__loadI64($l8 + 536);
F1879::run($t277, $t278, $t279);
if ((($l11 < 1))) { goto B971; }
namespace\f64(($l8 + 544) & 0xFFFFFFFF);
B971:
namespace\__fill($__bloodpdfEngineM, $l0, 0, 49);
goto B27;
B948:
namespace\f187(($l8 + 440) & 0xFFFFFFFF, ($l8 + 360) & 0xFFFFFFFF);
if ((((namespace\__loadI64($l8 + 376)) < 1))) { goto B225; }
namespace\f64(($l8 + 360) & 0xFFFFFFFF);
goto B225;
B942:
namespace\f45(2010205049, 296);
namespace\__trap();
B924:
namespace\f64(($l8 + 360) & 0xFFFFFFFF);
B923:
$l24 = (($l17 < -6917529027641081856)) ? (((($l17 >> 56) & 255)) & 31) : $l24;
if ((($l17 < 1))) { goto B992; }
namespace\f64(($l8 + 176) & 0xFFFFFFFF);
B992:
if ((($l24 === 0))) { goto B225; }
if ((((namespace\__loadI64($l8 + 456)) === 0))) { goto B999; }
namespace\f85((namespace\__loadI6432U($l8 + 440)));
B999:
$t288 = namespace\__loadI32($l8 + 464);
$t289 = namespace\__loadI64($l8 + 472);
$t290 = namespace\__loadI64($l8 + 480);
F1729::run($t288, $t289, $t290);
$t291 = namespace\__loadI32($l8 + 520);
$t292 = namespace\__loadI64($l8 + 528);
$t293 = namespace\__loadI64($l8 + 536);
F1879::run($t291, $t292, $t293);
if ((($l11 < 1))) { goto B1014; }
namespace\f64(($l8 + 544) & 0xFFFFFFFF);
B1014:
namespace\__fill($__bloodpdfEngineM, $l0, 0, 49);
goto B27;
B225:
$l6 = (namespace\__loadI32((($l9 + 8) & 0xFFFFFFFF)));
continue 1;
}
B27:
$__bloodpdfEngineG0 = ($l8 + 624) & 0xFFFFFFFF;
}
}
