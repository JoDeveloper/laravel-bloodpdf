<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1249 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9, $l10, $l11) {
global $__bloodpdfEngineG0;
$l13 = 0;
$l14 = 0;
$l15 = 0;
$l16 = 0;
$l17 = 0;
$l12 = ($__bloodpdfEngineG0 - 112) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l12;
$t0 = namespace\__loadI6432U($l0 + 48);
namespace\f20(($l12 + 96) & 0xFFFFFFFF, $l5, 0, $t0, 0);
if (((((int)(((namespace\__loadI64($l12 + 104)) === 0))) === 0))) { goto B37; }
$l13 = (namespace\__loadI64($l12 + 96));
$l5 = (\is_int($v64 = $l13 + $l4) ? $v64 : namespace\__add64($l13, $l4));
if (((($l5 ^ \PHP_INT_MIN) < ($l13 ^ \PHP_INT_MIN)))) { goto B36; }
$l14 = (namespace\__loadI328U($l0 + 56));
$t7 = (namespace\__loadI328U($l0 + 57));
if ($t7 === 0) { goto B52; } elseif ($t7 === 1) { goto B18; } elseif ($t7 === 2) { goto B51; } elseif ($t7 === 3) { goto B50; } elseif ($t7 === 4) { goto B49; } elseif ($t7 === 5) { goto B18; } elseif ($t7 === 6) { goto B48; } else { goto B18; }
B52:
if ((($l14 < 8))) { goto B60; }
if ((($l14 !== 8))) { goto B63; }
if ((!(($l3 ^ \PHP_INT_MIN) < ($l2 ^ \PHP_INT_MIN)))) { goto B35; }
$l6 = (namespace\__loadI328U((($l1 + (($l3 & 0xFFFFFFFF))) & 0xFFFFFFFF)));
goto B58;
B63:
if ((($l3 >= 0))) { goto B59; }
namespace\f45(1156251316, 40);
namespace\__trap();
B60:
$l6 = (F2412::run($l1, $l2, $l14, $l3)) & 255;
$l15 = $l6;
$t14 = ($l14 + 4294967295) & 0xFFFFFFFF;
if ($t14 === 0) { goto B82; } elseif ($t14 === 1) { goto B81; } elseif ($t14 === 2) { goto B57; } elseif ($t14 === 3) { goto B80; } else { goto B57; }
B82:
$l15 = ($l6) ? 4294967295 : 0;
goto B57;
B81:
$l15 = (($l6 * 85) & 0xFFFFFFFF);
if (((($l15 >> (8 & 31)) === 0))) { goto B57; }
namespace\f45(87796320, 14);
namespace\__trap();
B80:
$l15 = (($l6 * 17) & 0xFFFFFFFF);
if (((($l15 >> (8 & 31)) === 0))) { goto B57; }
namespace\f45(87796320, 21);
namespace\__trap();
B59:
$l6 = (F1252::run($l1, $l2, $l3 << (1 & 63)));
B58:
$l15 = (($l14 === 8)) ? $l6 : (($l6 & 65280) >> (8 & 31));
B57:
if ((!(($l5 ^ \PHP_INT_MIN) < ($l9 ^ \PHP_INT_MIN)))) { goto B34; }
$l1 = ($l5 & 0xFFFFFFFF);
namespace\__storeI328((($l8 + $l1) & 0xFFFFFFFF), $l15);
if (((($l7 & 1) === 0))) { goto B18; }
$t20 = namespace\__loadI32($l0 + 24);
$l2 = (namespace\__loadI64($l0 + 32));
$l0 = (F1252::run((($l2 === 0)) ? 1298688 : $t20, $l2, 0));
if ((!(($l5 ^ \PHP_INT_MIN) < ($l11 ^ \PHP_INT_MIN)))) { goto B33; }
$l14 = ((($l6 & 65535) !== ($l0 & 65535))) ? 4294967295 : 0;
goto B19;
B51:
if ((($l14 === 8))) { goto B22; }
namespace\f20(($l12 + 32) & 0xFFFFFFFF, $l3, 0, 6, 0);
if ((((namespace\__loadI64($l12 + 40)) === 0))) { goto B125; }
namespace\f45(1156251316, 104);
namespace\__trap();
B125:
$l3 = (namespace\__loadI64($l12 + 32));
$l6 = (F1252::run($l1, $l2, $l3));
$l15 = (F1252::run($l1, $l2, (\is_int($v64 = $l3 + 2) ? $v64 : namespace\__add64($l3, 2))));
$l4 = (\is_int($v64 = $l3 + 4) ? $v64 : namespace\__add64($l3, 4));
if (((($l4 ^ \PHP_INT_MIN) < ($l3 ^ \PHP_INT_MIN)))) { goto B32; }
$l16 = (F1252::run($l1, $l2, $l4));
goto B21;
B50:
if ((($l14 < 8))) { goto B24; }
if ((!(($l3 ^ \PHP_INT_MIN) < ($l2 ^ \PHP_INT_MIN)))) { goto B31; }
$l1 = (namespace\__loadI328U((($l1 + (($l3 & 0xFFFFFFFF))) & 0xFFFFFFFF)));
goto B23;
B49:
if ((($l14 === 8))) { goto B27; }
if ((!namespace\__ltu64(4611686018427387903, $l3))) { goto B26; }
namespace\f45(1156251316, 350);
namespace\__trap();
B48:
if ((($l14 === 8))) { goto B30; }
if ((!namespace\__ltu64(2305843009213693951, $l3))) { goto B29; }
namespace\f45(1156251316, 430);
namespace\__trap();
B37:
namespace\f45(1156251316, 6);
namespace\__trap();
B36:
namespace\f45(1156251316, 5);
namespace\__trap();
B35:
namespace\f48(1156251316, 35);
namespace\__trap();
B34:
namespace\f48(1156251316, 63);
namespace\__trap();
B33:
namespace\f48(1156251316, 76);
namespace\__trap();
B32:
namespace\f45(1156251316, 142);
namespace\__trap();
B31:
namespace\f48(1156251316, 260);
namespace\__trap();
B30:
if ((!namespace\__ltu64($l3, 4611686018427387904))) { goto B189; }
$l3 = $l3 << (2 & 63);
if (((($l3 ^ \PHP_INT_MIN) < ($l2 ^ \PHP_INT_MIN)))) { goto B192; }
namespace\f48(1156251316, 423);
namespace\__trap();
B192:
$l4 = $l3 | 1;
if (((($l4 ^ \PHP_INT_MIN) < ($l2 ^ \PHP_INT_MIN)))) { goto B199; }
namespace\f48(1156251316, 438);
namespace\__trap();
B199:
$l13 = $l3 | 2;
if (((($l13 ^ \PHP_INT_MIN) < ($l2 ^ \PHP_INT_MIN)))) { goto B206; }
namespace\f48(1156251316, 457);
namespace\__trap();
B206:
$l17 = $l3 | 3;
if ((!(($l17 ^ \PHP_INT_MIN) < ($l2 ^ \PHP_INT_MIN)))) { goto B188; }
$l0 = (namespace\__loadI328U((($l1 + (($l3 & 0xFFFFFFFF))) & 0xFFFFFFFF)));
goto B28;
B189:
namespace\f45(1156251316, 425);
namespace\__trap();
B188:
namespace\f48(1156251316, 476);
namespace\__trap();
B29:
$l3 = $l3 << (3 & 63);
if (((($l3 ^ \PHP_INT_MIN) < ($l2 ^ \PHP_INT_MIN)))) { goto B226; }
namespace\f48(1156251316, 428);
namespace\__trap();
B226:
$l4 = $l3 | 2;
if (((($l4 ^ \PHP_INT_MIN) < ($l2 ^ \PHP_INT_MIN)))) { goto B233; }
namespace\f48(1156251316, 445);
namespace\__trap();
B233:
$l13 = $l3 | 4;
if (((($l13 ^ \PHP_INT_MIN) < ($l2 ^ \PHP_INT_MIN)))) { goto B240; }
namespace\f48(1156251316, 464);
namespace\__trap();
B240:
$l17 = $l3 | 6;
if ((!(($l17 ^ \PHP_INT_MIN) < ($l2 ^ \PHP_INT_MIN)))) { goto B247; }
$l0 = (namespace\__loadI328U((($l1 + (($l3 & 0xFFFFFFFF))) & 0xFFFFFFFF)));
goto B28;
B247:
namespace\f48(1156251316, 483);
namespace\__trap();
B28:
namespace\f20(($l12 + 80) & 0xFFFFFFFF, $l5, 0, 3, 0);
if (((((int)(((namespace\__loadI64($l12 + 88)) === 0))) === 0))) { goto B263; }
$l2 = (namespace\__loadI64($l12 + 80));
if ((!(($l2 ^ \PHP_INT_MIN) < ($l9 ^ \PHP_INT_MIN)))) { goto B262; }
$l14 = (namespace\__loadI328U((($l1 + (($l17 & 0xFFFFFFFF))) & 0xFFFFFFFF)));
$l6 = (namespace\__loadI328U((($l1 + (($l13 & 0xFFFFFFFF))) & 0xFFFFFFFF)));
$l1 = (namespace\__loadI328U((($l1 + (($l4 & 0xFFFFFFFF))) & 0xFFFFFFFF)));
namespace\__storeI328((($l8 + (($l2 & 0xFFFFFFFF))) & 0xFFFFFFFF), $l0);
$l3 = (\is_int($v64 = $l2 + 1) ? $v64 : namespace\__add64($l2, 1));
if ((!(($l3 ^ \PHP_INT_MIN) < ($l9 ^ \PHP_INT_MIN)))) { goto B261; }
namespace\__storeI328((($l8 + (($l3 & 0xFFFFFFFF))) & 0xFFFFFFFF), $l1);
$l2 = (\is_int($v64 = $l2 + 2) ? $v64 : namespace\__add64($l2, 2));
if ((!(($l2 ^ \PHP_INT_MIN) < ($l9 ^ \PHP_INT_MIN)))) { goto B260; }
namespace\__storeI328((($l8 + (($l2 & 0xFFFFFFFF))) & 0xFFFFFFFF), $l6);
if (((($l7 & 1) === 0))) { goto B18; }
if ((!(($l5 ^ \PHP_INT_MIN) < ($l11 ^ \PHP_INT_MIN)))) { goto B259; }
goto B20;
B263:
namespace\f45(1156251316, 494);
namespace\__trap();
B262:
namespace\f48(1156251316, 491);
namespace\__trap();
B261:
namespace\f48(1156251316, 498);
namespace\__trap();
B260:
namespace\f48(1156251316, 507);
namespace\__trap();
B259:
namespace\f48(1156251316, 518);
namespace\__trap();
B27:
if ((($l3 <= -1))) { goto B308; }
$l3 = $l3 << (1 & 63);
if (((($l3 ^ \PHP_INT_MIN) < ($l2 ^ \PHP_INT_MIN)))) { goto B311; }
namespace\f48(1156251316, 343);
namespace\__trap();
B311:
$l4 = $l3 | 1;
if ((!(($l4 ^ \PHP_INT_MIN) < ($l2 ^ \PHP_INT_MIN)))) { goto B307; }
goto B25;
B308:
namespace\f45(1156251316, 345);
namespace\__trap();
B307:
namespace\f48(1156251316, 358);
namespace\__trap();
B26:
$l3 = $l3 << (2 & 63);
if (((($l3 ^ \PHP_INT_MIN) < ($l2 ^ \PHP_INT_MIN)))) { goto B329; }
namespace\f48(1156251316, 348);
namespace\__trap();
B329:
$l4 = $l3 | 2;
if (((($l4 ^ \PHP_INT_MIN) < ($l2 ^ \PHP_INT_MIN)))) { goto B25; }
namespace\f48(1156251316, 365);
namespace\__trap();
B25:
$l14 = (namespace\__loadI328U((($l1 + (($l4 & 0xFFFFFFFF))) & 0xFFFFFFFF)));
$l0 = (namespace\__loadI328U((($l1 + (($l3 & 0xFFFFFFFF))) & 0xFFFFFFFF)));
if (((($l6 & 1) === 0))) { goto B349; }
$l2 = $l5;
if (((($l5 ^ \PHP_INT_MIN) < ($l9 ^ \PHP_INT_MIN)))) { goto B348; }
namespace\f48(1156251316, 375);
namespace\__trap();
B349:
namespace\f20(($l12 + 64) & 0xFFFFFFFF, $l5, 0, 3, 0);
if ((((namespace\__loadI64($l12 + 72)) === 0))) { goto B359; }
namespace\f45(1156251316, 384);
namespace\__trap();
B359:
$l2 = (namespace\__loadI64($l12 + 64));
if ((!(($l2 ^ \PHP_INT_MIN) < ($l9 ^ \PHP_INT_MIN)))) { goto B347; }
namespace\__storeI328((($l8 + (($l2 & 0xFFFFFFFF))) & 0xFFFFFFFF), $l0);
$l3 = (\is_int($v64 = $l2 + 1) ? $v64 : namespace\__add64($l2, 1));
if ((!(($l3 ^ \PHP_INT_MIN) < ($l9 ^ \PHP_INT_MIN)))) { goto B346; }
namespace\__storeI328((($l8 + (($l3 & 0xFFFFFFFF))) & 0xFFFFFFFF), $l0);
$l2 = (\is_int($v64 = $l2 + 2) ? $v64 : namespace\__add64($l2, 2));
if (((($l2 ^ \PHP_INT_MIN) < ($l9 ^ \PHP_INT_MIN)))) { goto B348; }
namespace\f48(1156251316, 397);
namespace\__trap();
B348:
namespace\__storeI328((($l8 + (($l2 & 0xFFFFFFFF))) & 0xFFFFFFFF), $l0);
if (((($l7 & 1) === 0))) { goto B18; }
if (((($l5 ^ \PHP_INT_MIN) < ($l11 ^ \PHP_INT_MIN)))) { goto B20; }
namespace\f48(1156251316, 408);
namespace\__trap();
B347:
namespace\f48(1156251316, 381);
namespace\__trap();
B346:
namespace\f48(1156251316, 388);
namespace\__trap();
B24:
$l1 = (F2412::run($l1, $l2, $l14, $l3)) & 255;
B23:
$l3 = $l1 & 255;
$l4 = (\is_int($v64 = $l3 * 3) ? $v64 : namespace\__mul64($l3, 3));
$l13 = (\is_int($v64 = $l4 + 2) ? $v64 : namespace\__add64($l4, 2));
$t79 = namespace\__loadI64($l0 + 8);
if ((!(($l13 ^ \PHP_INT_MIN) < ($t79 ^ \PHP_INT_MIN)))) { goto B402; }
namespace\f20(($l12 + 48) & 0xFFFFFFFF, $l5, 0, 3, 0);
if (((((int)(((namespace\__loadI64($l12 + 56)) === 0))) === 0))) { goto B401; }
$l2 = (namespace\__loadI64($l12 + 48));
if ((!(($l2 ^ \PHP_INT_MIN) < ($l9 ^ \PHP_INT_MIN)))) { goto B400; }
$l6 = (namespace\__loadI32($l0));
$l14 = ($l6 + (($l4 & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t86 = namespace\__loadI328U($l14);
namespace\__storeI328((($l8 + (($l2 & 0xFFFFFFFF))) & 0xFFFFFFFF), $t86);
$l4 = (\is_int($v64 = $l2 + 1) ? $v64 : namespace\__add64($l2, 1));
if ((!(($l4 ^ \PHP_INT_MIN) < ($l9 ^ \PHP_INT_MIN)))) { goto B399; }
$t88 = namespace\__loadI328U((($l14 + 1) & 0xFFFFFFFF));
namespace\__storeI328((($l8 + (($l4 & 0xFFFFFFFF))) & 0xFFFFFFFF), $t88);
$l2 = (\is_int($v64 = $l2 + 2) ? $v64 : namespace\__add64($l2, 2));
if ((!(($l2 ^ \PHP_INT_MIN) < ($l9 ^ \PHP_INT_MIN)))) { goto B398; }
$t90 = namespace\__loadI328U((($l6 + (($l13 & 0xFFFFFFFF))) & 0xFFFFFFFF));
namespace\__storeI328((($l8 + (($l2 & 0xFFFFFFFF))) & 0xFFFFFFFF), $t90);
B402:
if (((($l7 & 1) === 0))) { goto B18; }
$l14 = 255;
$t92 = namespace\__loadI64($l0 + 32);
if ((!(($l3 ^ \PHP_INT_MIN) < ($t92 ^ \PHP_INT_MIN)))) { goto B436; }
$l14 = (namespace\__loadI328U((((namespace\__loadI32($l0 + 24)) + ($l1 & 255)) & 0xFFFFFFFF)));
B436:
if (((($l5 ^ \PHP_INT_MIN) < ($l11 ^ \PHP_INT_MIN)))) { goto B20; }
namespace\f48(1156251316, 318);
namespace\__trap();
B401:
namespace\f45(1156251316, 280);
namespace\__trap();
B400:
namespace\f48(1156251316, 277);
namespace\__trap();
B399:
namespace\f48(1156251316, 287);
namespace\__trap();
B398:
namespace\f48(1156251316, 301);
namespace\__trap();
B22:
namespace\f20(($l12 + 16) & 0xFFFFFFFF, $l3, 0, 3, 0);
if (((((int)(((namespace\__loadI64($l12 + 24)) === 0))) === 0))) { goto B17; }
$l3 = (namespace\__loadI64($l12 + 16));
if (((($l3 ^ \PHP_INT_MIN) < ($l2 ^ \PHP_INT_MIN)))) { goto B465; }
namespace\f48(1156251316, 97);
namespace\__trap();
B465:
$l4 = (\is_int($v64 = $l3 + 1) ? $v64 : namespace\__add64($l3, 1));
if (((($l4 ^ \PHP_INT_MIN) < ($l2 ^ \PHP_INT_MIN)))) { goto B473; }
namespace\f48(1156251316, 113);
namespace\__trap();
B473:
$l13 = (\is_int($v64 = $l3 + 2) ? $v64 : namespace\__add64($l3, 2));
if ((!(($l13 ^ \PHP_INT_MIN) < ($l2 ^ \PHP_INT_MIN)))) { goto B16; }
$l6 = (namespace\__loadI328U((($l1 + (($l3 & 0xFFFFFFFF))) & 0xFFFFFFFF)));
$l16 = (namespace\__loadI328U((($l1 + (($l13 & 0xFFFFFFFF))) & 0xFFFFFFFF)));
$l15 = (namespace\__loadI328U((($l1 + (($l4 & 0xFFFFFFFF))) & 0xFFFFFFFF)));
B21:
namespace\f20($l12, $l5, 0, 3, 0);
if (((((int)(((namespace\__loadI64($l12 + 8)) === 0))) === 0))) { goto B15; }
$l2 = (namespace\__loadI64($l12));
if ((!(($l2 ^ \PHP_INT_MIN) < ($l9 ^ \PHP_INT_MIN)))) { goto B14; }
$l1 = (int)(($l14 === 8));
namespace\__storeI328((($l8 + (($l2 & 0xFFFFFFFF))) & 0xFFFFFFFF), ($l1) ? $l6 : (($l6 & 65280) >> (8 & 31)));
$l3 = (\is_int($v64 = $l2 + 1) ? $v64 : namespace\__add64($l2, 1));
if ((!(($l3 ^ \PHP_INT_MIN) < ($l9 ^ \PHP_INT_MIN)))) { goto B13; }
namespace\__storeI328((($l8 + (($l3 & 0xFFFFFFFF))) & 0xFFFFFFFF), ($l1) ? $l15 : (($l15 & 65280) >> (8 & 31)));
$l2 = (\is_int($v64 = $l2 + 2) ? $v64 : namespace\__add64($l2, 2));
if ((!(($l2 ^ \PHP_INT_MIN) < ($l9 ^ \PHP_INT_MIN)))) { goto B12; }
namespace\__storeI328((($l8 + (($l2 & 0xFFFFFFFF))) & 0xFFFFFFFF), ($l1) ? $l16 : (($l16 & 65280) >> (8 & 31)));
if (((($l7 & 1) === 0))) { goto B18; }
$t113 = namespace\__loadI32($l0 + 24);
$l2 = (namespace\__loadI64($l0 + 32));
$l0 = (($l2 === 0)) ? 1298688 : $t113;
$l1 = (F1252::run($l0, $l2, 0));
$l8 = (F1252::run($l0, $l2, 2));
$l0 = (F1252::run($l0, $l2, 4));
if ((!(($l5 ^ \PHP_INT_MIN) < ($l11 ^ \PHP_INT_MIN)))) { goto B11; }
$l14 = (0 - ((((int)((($l6 & 65535) !== ($l1 & 65535)))) | ((int)((($l15 & 65535) !== ($l8 & 65535))))) | ((int)((($l16 & 65535) !== ($l0 & 65535)))))) & 0xFFFFFFFF;
B20:
$l1 = ($l5 & 0xFFFFFFFF);
B19:
namespace\__storeI328((($l10 + $l1) & 0xFFFFFFFF), $l14);
B18:
$__bloodpdfEngineG0 = ($l12 + 112) & 0xFFFFFFFF;
return;
B17:
namespace\f45(1156251316, 99);
namespace\__trap();
B16:
namespace\f48(1156251316, 133);
namespace\__trap();
B15:
namespace\f45(1156251316, 184);
namespace\__trap();
B14:
namespace\f48(1156251316, 181);
namespace\__trap();
B13:
namespace\f48(1156251316, 188);
namespace\__trap();
B12:
namespace\f48(1156251316, 197);
namespace\__trap();
B11:
namespace\f48(1156251316, 226);
namespace\__trap();
}
}
