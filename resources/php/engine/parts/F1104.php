<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1104 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineG0;
$l5 = 0;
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
$l16 = 0.0;
$l17 = 0.0;
$l18 = 0;
$l19 = 0.0;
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
$l32 = 0;
$l33 = 0.0;
$l34 = 0.0;
$l4 = ($__bloodpdfEngineG0 - 448) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
namespace\f968(($l4 + 120) & 0xFFFFFFFF, $l1);
$l5 = (namespace\__loadI64($l4 + 136));
$l6 = (namespace\__loadI32($l4 + 120));
$l7 = (namespace\__loadI64($l4 + 128));
if ((((1 ^ \PHP_INT_MIN) < ($l7 ^ \PHP_INT_MIN)))) { goto B41; }
$t4 = ($l7 & 0xFFFFFFFF);
if ($t4 === 0) { goto B47; } elseif ($t4 === 1) { goto B46; } else { goto B47; }
B47:
namespace\f315($l6, 0, $l5);
namespace\__storeI328($l0 + 40, 2);
namespace\__storeF64($l0 + 32, $l3);
namespace\__storeI64($l0 + 24, 0);
namespace\__storeI328($l0 + 16, 2);
namespace\__storeF64($l0 + 8, $l3);
namespace\__storeI64($l0, 0);
goto B40;
B46:
F284::run(($l4 + 96) & 0xFFFFFFFF, $l6);
$l8 = (namespace\__loadI64($l4 + 112));
namespace\__storeI64($l4 + 424, $l8);
$l9 = (namespace\__loadI64($l4 + 104));
namespace\__storeI64($l4 + 416, $l9);
namespace\__storeI32($l4 + 412, (namespace\__loadI32($l4 + 100)));
$l10 = (namespace\__loadI32($l4 + 96));
namespace\__storeI32($l4 + 408, $l10);
$l1 = 0;
$l9 = namespace\__add64(((($l8 < -6917529027641081856)) ? (((($l8 >> 56) & 255)) & 31) : $l9), -3);
if ((((3 ^ \PHP_INT_MIN) < ($l9 ^ \PHP_INT_MIN)))) { goto B73; }
$t10 = ($l9 & 0xFFFFFFFF);
if ($t10 === 0) { goto B78; } elseif ($t10 === 1) { goto B73; } elseif ($t10 === 2) { goto B73; } elseif ($t10 === 3) { goto B77; } else { goto B78; }
B78:
if (((namespace\f21((($l8 < -6917529027641081856)) ? (($l4 + 408) & 0xFFFFFFFF) : $l10, 1054498, 3)))) { goto B73; }
$l1 = ($l0 + 24) & 0xFFFFFFFF;
if ((($l8 < 1))) { goto B86; }
namespace\f64(($l4 + 408) & 0xFFFFFFFF);
B86:
namespace\f315($l6, 1, $l5);
namespace\__storeI328($l0 + 40, 2);
namespace\__storeI64($l0 + 8, 4632233691727265792);
namespace\__storeI64($l0, 0);
namespace\__storeI328($l0 + 16, 2);
namespace\__storeI64($l1, 0);
namespace\__storeI64($l1 + 8, 0);
goto B40;
B77:
$l1 = (int)(((namespace\f21((($l8 < -6917529027641081856)) ? (($l4 + 408) & 0xFFFFFFFF) : $l10, 1055486, 6)) === 0));
B73:
if ((($l8 < 1))) { goto B103; }
namespace\f64(($l4 + 408) & 0xFFFFFFFF);
B103:
if ((($l1 === 0))) { goto B108; }
namespace\f315($l6, 1, $l5);
namespace\__storeI328($l0 + 40, 2);
namespace\__storeI64($l0 + 8, 4632233691727265792);
namespace\__storeI64($l0, 0);
namespace\__storeI328($l0 + 16, 2);
namespace\__storeI64($l0 + 32, 4636737291354636288);
namespace\__storeI64($l0 + 24, 0);
goto B40;
B108:
F2433::run(($l4 + 352) & 0xFFFFFFFF, $l6, 1, $l2);
namespace\f315($l6, 1, $l5);
if ((((namespace\__loadI328U($l4 + 352)) !== 1))) { goto B122; }
$l8 = (namespace\__loadI64($l4 + 376));
namespace\__storeI64($l4 + 400, $l8);
$l9 = (namespace\__loadI64($l4 + 368));
namespace\__storeI64($l4 + 392, $l9);
$l11 = (namespace\__loadI64($l4 + 360));
namespace\__storeI64($l4 + 384, $l11);
namespace\__storeI64($l0 + 32, 4632233691727265792);
namespace\__storeI64($l0 + 24, 0);
namespace\__storeI328($l0 + 40, 2);
namespace\__storeI64($l0, $l11);
namespace\__storeI64($l0 + 8, $l9);
namespace\__storeI64($l0 + 16, $l8);
goto B40;
B122:
namespace\__storeI328($l0 + 40, 2);
namespace\__storeF64($l0 + 32, $l3);
namespace\__storeI64($l0 + 24, 0);
namespace\__storeI328($l0 + 16, 2);
namespace\__storeF64($l0 + 8, $l3);
namespace\__storeI64($l0, 0);
goto B40;
B41:
if (((($l7 ^ \PHP_INT_MIN) < (3 ^ \PHP_INT_MIN)))) { goto B151; }
$l12 = ($l4 + 377) & 0xFFFFFFFF;
$l13 = (($l4 + 328) & 0xFFFFFFFF) | 1;
$l14 = (($l4 + 328) & 0xFFFFFFFF) | 2;
$l15 = 0;
$l8 = 0;
$l16 = 0.0;
$l17 = $l3;
$l18 = 2;
$l19 = 0.0;
$l20 = $l3;
$l21 = 2;
$l22 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((!(($l8 ^ \PHP_INT_MIN) < ($l7 ^ \PHP_INT_MIN)))) { goto B170; }
F284::run(($l4 + 24) & 0xFFFFFFFF, ($l6 + (namespace\__mul32((($l8 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF);
$l9 = (namespace\__loadI64($l4 + 40));
namespace\__storeI64($l4 + 344, $l9);
$l23 = (namespace\__loadI64($l4 + 32));
namespace\__storeI64($l4 + 336, $l23);
namespace\__storeI32($l4 + 332, (namespace\__loadI32($l4 + 28)));
$l1 = (namespace\__loadI32($l4 + 24));
namespace\__storeI32($l4 + 328, $l1);
$l11 = (\is_int($v64 = $l8 + 1) ? $v64 : namespace\__add64($l8, 1));
if (((($l11 ^ \PHP_INT_MIN) < ($l7 ^ \PHP_INT_MIN)))) { goto B169; }
$l24 = 0;
$l10 = 0;
$l25 = 1098293;
$l26 = 0;
goto B168;
B170:
namespace\f315($l6, $l7, $l5);
namespace\__storeI328($l0 + 16, $l21);
namespace\__storeF64($l0 + 8, $l20);
namespace\__storeF64($l0, $l19);
namespace\__storeI328($l0 + 40, $l18);
namespace\__storeF64($l0 + 32, $l17);
namespace\__storeF64($l0 + 24, $l16);
namespace\__storeI32($l0 + 17, (namespace\__loadI32($l4 + 440)));
namespace\__storeI32($l0 + 20, (namespace\__loadI32($l4 + 443)));
namespace\__storeI32($l0 + 41, (namespace\__loadI32($l4 + 432)));
namespace\__storeI32($l0 + 44, (namespace\__loadI32($l4 + 435)));
goto B40;
B169:
F284::run($l4, ($l6 + (namespace\__mul32((($l11 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF);
$l26 = (namespace\__loadI64($l4 + 16));
$l24 = (namespace\__loadI64($l4 + 8));
$l10 = (namespace\__loadI32($l4 + 4));
$l25 = (namespace\__loadI32($l4));
B168:
namespace\__storeI64($l4 + 320, $l26);
namespace\__storeI64($l4 + 312, $l24);
namespace\__storeI32($l4 + 308, $l10);
namespace\__storeI32($l4 + 304, $l25);
$l10 = (int)(($l9 < -6917529027641081856));
$l23 = namespace\__add64((($l10) ? (((($l9 >> 56) & 255)) & 31) : $l23), -3);
$l27 = ($l23 & 0xFFFFFFFF);
$l28 = (int)(((3 ^ \PHP_INT_MIN) < ($l23 ^ \PHP_INT_MIN)));
if (($l28)) { goto B257; }
$t38 = $l27;
if ($t38 === 0) { goto B266; } elseif ($t38 === 1) { goto B261; } elseif ($t38 === 2) { goto B265; } elseif ($t38 === 3) { goto B264; } else { goto B266; }
B266:
if ((((namespace\f21(($l10) ? (($l4 + 328) & 0xFFFFFFFF) : $l1, 1054498, 3)) === 0))) { goto B263; }
goto B257;
B265:
if (((namespace\f21(($l10) ? (($l4 + 328) & 0xFFFFFFFF) : $l1, 1051824, 5)))) { goto B257; }
goto B251;
B264:
$l29 = ($l10) ? (($l4 + 328) & 0xFFFFFFFF) : $l1;
if (((namespace\f21($l29, 1055486, 6)))) { goto B262; }
B263:
$l30 = 0;
if ((($l26 < 1))) { goto B250; }
namespace\f64(($l4 + 304) & 0xFFFFFFFF);
goto B250;
B262:
if (((namespace\f21($l29, 1053886, 6)))) { goto B257; }
if (($l22 & 1)) { goto B256; }
$l30 = $l15;
$l31 = (int)(($l26 < -6917529027641081856));
$l24 = namespace\__add64((($l31) ? (((($l26 >> 56) & 255)) & 31) : $l24), -3);
if ((((3 ^ \PHP_INT_MIN) < ($l24 ^ \PHP_INT_MIN)))) { goto B253; }
$l30 = $l15;
$t50 = ($l24 & 0xFFFFFFFF);
if ($t50 === 0) { goto B255; } elseif ($t50 === 1) { goto B253; } elseif ($t50 === 2) { goto B253; } elseif ($t50 === 3) { goto B254; } else { goto B255; }
B261:
if ((((namespace\f21(($l10) ? (($l4 + 328) & 0xFFFFFFFF) : $l1, 1051993, 4)) === 0))) { goto B251; }
B257:
if ((($l26 < 1))) { goto B309; }
namespace\f64(($l4 + 304) & 0xFFFFFFFF);
B309:
$l30 = $l22 ^ 1;
goto B250;
B256:
$l30 = 0;
if ((($l26 >= 1))) { goto B252; }
goto B249;
B255:
$l30 = $l15;
if (((namespace\f21(($l31) ? (($l4 + 304) & 0xFFFFFFFF) : $l25, 1054498, 3)))) { goto B253; }
$l30 = 1;
if ((($l26 < 1))) { goto B249; }
goto B252;
B254:
$l30 = ((int)(((namespace\f21(($l31) ? (($l4 + 304) & 0xFFFFFFFF) : $l25, 1055486, 6)) === 0))) | $l15;
B253:
if ((($l26 < 1))) { goto B249; }
B252:
namespace\f64(($l4 + 304) & 0xFFFFFFFF);
goto B249;
B251:
$l30 = 1;
if ((($l26 < 1))) { goto B250; }
namespace\f64(($l4 + 304) & 0xFFFFFFFF);
B250:
$l29 = ($l10) ? (($l4 + 328) & 0xFFFFFFFF) : $l1;
if ((($l28 === 0))) { goto B346; }
$l32 = 0;
$l33 = 0.0;
$l31 = 1;
goto B247;
B346:
$t62 = $l27;
if ($t62 === 0) { goto B354; } elseif ($t62 === 1) { goto B355; } elseif ($t62 === 2) { goto B356; } elseif ($t62 === 3) { goto B249; } else { goto B354; }
B356:
$l31 = 1;
$l32 = (int)(((namespace\f21($l29, 1051824, 5)) === 0));
$l33 = 0.0;
$t64 = namespace\__loadI6432U((($l10) ? $l13 : (($l1 + 1) & 0xFFFFFFFF)));
$l26 = (namespace\__loadI6432U($l29));
if ((((($t64 << (32 & 63)) | $l26) === 8388068008398383474))) { goto B248; }
$l34 = 0.0;
goto B242;
B355:
$l32 = 0;
if ((((namespace\__loadI32($l29)) === 1952867692))) { goto B248; }
$l33 = 0.0;
$l31 = 1;
$l34 = 0.0;
goto B236;
B354:
$l31 = 1;
$l33 = 0.0;
$l32 = 0;
$t69 = namespace\__loadI648U((($l10) ? $l13 : (($l1 + 1) & 0xFFFFFFFF)));
$t70 = namespace\__loadI648U((($l10) ? $l14 : (($l1 + 2) & 0xFFFFFFFF)));
$l26 = (namespace\__loadI648U($l29));
if (((((($t69 << (8 & 63)) | ($t70 << (16 & 63))) | $l26) === 7368564))) { goto B248; }
$l34 = 0.0;
goto B240;
B249:
$l32 = (int)(((namespace\f21($l29, 1055486, 6)) === 0));
$t74 = namespace\__loadI6432U((($l10) ? $l14 : (($l1 + 2) & 0xFFFFFFFF)));
$l26 = (namespace\__loadI6432U($l29));
if ((((($t74 << (32 & 63)) | $l26) === 7885649516067843938))) { goto B248; }
$l33 = 0.0;
$l31 = 1;
$l34 = 0.0;
goto B245;
B248:
$l33 = 0.0;
$l31 = 1;
if ((!(($l11 ^ \PHP_INT_MIN) < ($l7 ^ \PHP_INT_MIN)))) { goto B247; }
F927::run(($l4 + 352) & 0xFFFFFFFF, ($l6 + (namespace\__mul32((($l11 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF, $l2);
if ((((namespace\__loadI328U($l4 + 352)) !== 1))) { goto B247; }
namespace\__storeI32($l4 + 296, (namespace\__loadI32($l12)));
namespace\__storeI32($l4 + 299, (namespace\__loadI32($l12 + 3)));
$l11 = (\is_int($v64 = $l8 + 2) ? $v64 : namespace\__add64($l8, 2));
$l31 = (namespace\__loadI328U($l4 + 376));
$l33 = (namespace\__loadF64($l4 + 368));
$l34 = (namespace\__loadF64($l4 + 360));
goto B246;
B247:
$l34 = 0.0;
B246:
$l25 = 0;
if (($l28)) { goto B235; }
$t86 = $l27;
if ($t86 === 0) { goto B241; } elseif ($t86 === 1) { goto B244; } elseif ($t86 === 2) { goto B243; } elseif ($t86 === 3) { goto B431; } else { goto B241; }
B431:
$l26 = (namespace\__loadI6432U($l29));
B245:
if ((((((namespace\__loadI6432U((($l10) ? $l14 : (($l1 + 2) & 0xFFFFFFFF)))) << (32 & 63)) | $l26) !== 8243122710720177507))) { goto B237; }
if ((($l9 < 1))) { goto B441; }
namespace\f64(($l4 + 328) & 0xFFFFFFFF);
B441:
if (($l30 & 1)) { goto B239; }
$l18 = 2;
$l17 = 50.0;
goto B230;
B244:
if ((((namespace\__loadI32($l29)) !== 1952867692))) { goto B235; }
if ((($l9 < 1))) { goto B234; }
namespace\f64(($l4 + 328) & 0xFFFFFFFF);
goto B234;
B243:
$l26 = (namespace\__loadI6432U($l29));
B242:
if ((((((namespace\__loadI6432U((($l10) ? $l13 : (($l1 + 1) & 0xFFFFFFFF)))) << (32 & 63)) | $l26) === 8388068008398383474))) { goto B238; }
goto B236;
B241:
$l26 = (namespace\__loadI648U($l29));
B240:
$t99 = namespace\__loadI648U((($l10) ? $l13 : (($l1 + 1) & 0xFFFFFFFF)));
$t100 = namespace\__loadI648U((($l10) ? $l14 : (($l1 + 2) & 0xFFFFFFFF)));
if (((((($t99 << (8 & 63)) | $l26) | ($t100 << (16 & 63))) !== 7368564))) { goto B236; }
if ((($l9 < 1))) { goto B234; }
namespace\f64(($l4 + 328) & 0xFFFFFFFF);
goto B234;
B239:
$l1 = ($l4 + 440) & 0xFFFFFFFF;
$l8 = $l11;
$l19 = 0.0;
$l20 = 50.0;
goto B231;
B238:
if ((($l9 < 1))) { goto B234; }
namespace\f64(($l4 + 328) & 0xFFFFFFFF);
goto B234;
B237:
$l25 = (int)(((namespace\f21($l29, 1055486, 6)) === 0));
goto B235;
B236:
$l25 = 0;
B235:
if ((($l9 < 1))) { goto B497; }
namespace\f64(($l4 + 328) & 0xFFFFFFFF);
B497:
if ((($l25 === 0))) { goto B233; }
B234:
if ((($l32 === 0))) { goto B232; }
$l33 = (100.0) - $l33;
$l34 = -$l34;
if (($l30 & 1)) { goto B509; }
$l18 = 3;
$l17 = $l33;
$l16 = $l34;
goto B229;
B509:
$l1 = ($l4 + 440) & 0xFFFFFFFF;
$l8 = $l11;
$l19 = $l34;
$l20 = $l33;
$l21 = 3;
$l22 = 1;
goto B228;
B233:
F927::run(($l4 + 352) & 0xFFFFFFFF, ((($l6 + (namespace\__mul32((($l11 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF) + 4294967272) & 0xFFFFFFFF, $l2);
if (((namespace\__loadI328U($l4 + 352)))) { goto B526; }
if (($l30 & 1)) { goto B530; }
$l18 = 2;
$l17 = $l3;
goto B230;
B530:
$l1 = ($l4 + 440) & 0xFFFFFFFF;
$l8 = $l11;
$l19 = 0.0;
$l20 = $l3;
goto B231;
B526:
namespace\__storeI32($l4 + 288, (namespace\__loadI32($l12)));
namespace\__storeI32($l4 + 291, (namespace\__loadI32($l12 + 3)));
$l10 = (namespace\__loadI328U($l4 + 376));
$l33 = (namespace\__loadF64($l4 + 368));
$l34 = (namespace\__loadF64($l4 + 360));
if (($l30 & 1)) { goto B553; }
$l18 = $l10;
$l17 = $l33;
$l16 = $l34;
goto B229;
B553:
$l1 = ($l4 + 440) & 0xFFFFFFFF;
$l8 = $l11;
$l19 = $l34;
$l20 = $l33;
$l21 = $l10;
$l22 = 1;
goto B228;
B232:
namespace\__storeI32($l4 + 291, (namespace\__loadI32($l4 + 299)));
namespace\__storeI32($l4 + 288, (namespace\__loadI32($l4 + 296)));
if (($l30 & 1)) { goto B573; }
$l18 = $l31;
$l17 = $l33;
$l16 = $l34;
goto B229;
B573:
$l1 = ($l4 + 440) & 0xFFFFFFFF;
$l8 = $l11;
$l19 = $l34;
$l20 = $l33;
$l21 = $l31;
$l22 = 1;
goto B228;
B231:
$l21 = 2;
$l22 = 1;
goto B228;
B230:
$l16 = 0.0;
B229:
$l8 = $l11;
$l15 = 1;
$l1 = ($l4 + 432) & 0xFFFFFFFF;
B228:
namespace\__storeI32($l1 + 3, (namespace\__loadI32($l4 + 291)));
namespace\__storeI32($l1, (namespace\__loadI32($l4 + 288)));
continue 1;
}
B151:
F284::run(($l4 + 72) & 0xFFFFFFFF, $l6);
$l8 = (namespace\__loadI64($l4 + 88));
namespace\__storeI64($l4 + 232, $l8);
namespace\__storeI64($l4 + 224, (namespace\__loadI64($l4 + 80)));
namespace\__storeI64($l4 + 216, (namespace\__loadI64($l4 + 72)));
$l1 = (namespace\f341(1233496, ($l4 + 216) & 0xFFFFFFFF));
if ((($l8 < 1))) { goto B616; }
namespace\f64(($l4 + 216) & 0xFFFFFFFF);
B616:
if (((($l1 & 1) === 0))) { goto B623; }
$l1 = ($l6 + 24) & 0xFFFFFFFF;
F284::run(($l4 + 48) & 0xFFFFFFFF, $l1);
$l8 = (namespace\__loadI64($l4 + 64));
namespace\__storeI64($l4 + 208, $l8);
namespace\__storeI64($l4 + 200, (namespace\__loadI64($l4 + 56)));
namespace\__storeI64($l4 + 192, (namespace\__loadI64($l4 + 48)));
$l10 = (namespace\f341(1233472, ($l4 + 192) & 0xFFFFFFFF));
if ((($l8 < 1))) { goto B638; }
namespace\f64(($l4 + 192) & 0xFFFFFFFF);
if (($l10 & 1)) { goto B637; }
goto B623;
B638:
if (((($l10 & 1) === 0))) { goto B623; }
B637:
$l8 = (namespace\__loadI64($l1 + 16));
namespace\__storeI64($l4 + 280, $l8);
namespace\__storeI64($l4 + 272, (namespace\__loadI64($l1 + 8)));
namespace\__storeI64($l4 + 264, (namespace\__loadI64($l1)));
$l1 = 1;
if ((($l8 > 0))) { goto B622; }
if ((($l8 !== -5764607523034234880))) { goto B621; }
goto B622;
B623:
$l8 = (namespace\__loadI64($l6 + 16));
namespace\__storeI64($l4 + 280, $l8);
namespace\__storeI64($l4 + 272, (namespace\__loadI64($l6 + 8)));
namespace\__storeI64($l4 + 264, (namespace\__loadI64($l6)));
$l1 = 0;
if ((($l8 > 0))) { goto B622; }
if ((($l8 !== -5764607523034234880))) { goto B621; }
B622:
namespace\f115(($l4 + 264) & 0xFFFFFFFF);
B621:
namespace\__storeI64($l4 + 184, (namespace\__loadI64($l4 + 280)));
namespace\__storeI64($l4 + 176, (namespace\__loadI64($l4 + 272)));
namespace\__storeI64($l4 + 168, (namespace\__loadI64($l4 + 264)));
F2433::run(($l4 + 352) & 0xFFFFFFFF, ($l4 + 168) & 0xFFFFFFFF, 1, $l2);
if ((((namespace\__loadI64($l4 + 184)) < 1))) { goto B685; }
namespace\f64(($l4 + 168) & 0xFFFFFFFF);
B685:
if ((((namespace\__loadI328U($l4 + 352)) === 1))) { goto B692; }
$l10 = 2;
$l33 = 0.0;
$l34 = $l3;
goto B691;
B692:
namespace\__storeI32($l4 + 440, (namespace\__loadI32($l4 + 377)));
namespace\__storeI32($l4 + 443, (namespace\__loadI32($l4 + 380)));
$l33 = (namespace\__loadF64($l4 + 360));
$l34 = (namespace\__loadF64($l4 + 368));
$l10 = (namespace\__loadI328U($l4 + 376));
B691:
if ((($l1 === 0))) { goto B714; }
$l8 = (namespace\__loadI64($l6 + 16));
namespace\__storeI64($l4 + 256, $l8);
namespace\__storeI64($l4 + 248, (namespace\__loadI64($l6 + 8)));
namespace\__storeI64($l4 + 240, (namespace\__loadI64($l6)));
if ((($l8 > 0))) { goto B713; }
if ((($l8 === -5764607523034234880))) { goto B713; }
goto B712;
B714:
$l8 = (namespace\__loadI64((($l6 + 40) & 0xFFFFFFFF)));
namespace\__storeI64($l4 + 256, $l8);
namespace\__storeI64($l4 + 248, (namespace\__loadI64((($l6 + 32) & 0xFFFFFFFF))));
namespace\__storeI64($l4 + 240, (namespace\__loadI64((($l6 + 24) & 0xFFFFFFFF))));
if ((($l8 > 0))) { goto B713; }
if ((($l8 !== -5764607523034234880))) { goto B712; }
B713:
namespace\f115(($l4 + 240) & 0xFFFFFFFF);
B712:
namespace\__storeI64($l4 + 160, (namespace\__loadI64($l4 + 256)));
namespace\__storeI64($l4 + 152, (namespace\__loadI64($l4 + 248)));
namespace\__storeI64($l4 + 144, (namespace\__loadI64($l4 + 240)));
F2433::run(($l4 + 352) & 0xFFFFFFFF, ($l4 + 144) & 0xFFFFFFFF, 0, $l2);
if ((((namespace\__loadI64($l4 + 160)) < 1))) { goto B751; }
namespace\f64(($l4 + 144) & 0xFFFFFFFF);
B751:
namespace\f315($l6, $l7, $l5);
if ((((namespace\__loadI328U($l4 + 352)) === 1))) { goto B759; }
$l1 = 2;
$l19 = 0.0;
goto B758;
B759:
namespace\__storeI32($l4 + 432, (namespace\__loadI32($l4 + 377)));
namespace\__storeI32($l4 + 435, (namespace\__loadI32($l4 + 380)));
$l19 = (namespace\__loadF64($l4 + 360));
$l3 = (namespace\__loadF64($l4 + 368));
$l1 = (namespace\__loadI328U($l4 + 376));
B758:
namespace\__storeI328($l0 + 16, $l10);
namespace\__storeF64($l0 + 8, $l34);
namespace\__storeF64($l0, $l33);
namespace\__storeI32($l0 + 17, (namespace\__loadI32($l4 + 440)));
namespace\__storeI32($l0 + 20, (namespace\__loadI32($l4 + 443)));
namespace\__storeI328($l0 + 40, $l1);
namespace\__storeF64($l0 + 32, $l3);
namespace\__storeF64($l0 + 24, $l19);
namespace\__storeI32($l0 + 41, (namespace\__loadI32($l4 + 432)));
namespace\__storeI32($l0 + 44, (namespace\__loadI32($l4 + 435)));
B40:
$__bloodpdfEngineG0 = ($l4 + 448) & 0xFFFFFFFF;
}
}
