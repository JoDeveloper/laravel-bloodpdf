<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F147 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l11 = 0;
$l12 = 0;
$l13 = 0;
$l14 = 0.0;
$l15 = 0;
$l16 = 0;
$l17 = 0;
$l18 = 0;
$l19 = 0;
$l20 = 0;
$l21 = 0.0;
$l22 = 0.0;
$l23 = 0.0;
$l24 = 0.0;
$l25 = 0.0;
$l26 = 0.0;
$l27 = 0.0;
$l28 = 0.0;
$l9 = ($__bloodpdfEngineG0 - 496) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l9;
$l10 = (namespace\__loadF64($l5));
if (((($l3 & 1) === 0))) { goto B25; }
$t2 = namespace\__loadF64($l2 + 112);
$l10 = $l10 + $t2;
$t3 = namespace\__loadF64($l2 + 120);
namespace\__storeF64($l5, $l10 + $t3);
B25:
$l11 = (namespace\__loadI64($l2 + 240));
namespace\__storeI64($l2 + 240, 0);
$l12 = (namespace\__loadI64($l2 + 248));
namespace\__storeI64($l2 + 248, 0);
$l13 = (namespace\__loadI64($l2 + 256));
namespace\__storeI64($l2 + 256, 0);
namespace\__storeI64($l9 + 8, $l11);
namespace\__storeI64($l9 + 16, $l12);
namespace\__storeI64($l9 + 24, $l13);
$l14 = (namespace\__loadF64($l2 + 264));
$l15 = (namespace\__loadI328U($l2 + 272));
$l16 = $l3 & $l15;
if (($l16 & 1)) { goto B48; }
$l17 = (namespace\__loadI32($l2 + 228));
$l5 = (F148::run($l0, $l17, $l15 ^ 1, $l3 ^ 1));
goto B47;
B48:
$l17 = (namespace\__loadI32($l2 + 228));
$l5 = $l17;
B47:
$t13 = namespace\__loadI64($l0 + 736);
if ((!(($l5 ^ \PHP_INT_MIN) < ($t13 ^ \PHP_INT_MIN)))) { goto B69; }
$l18 = ((namespace\__loadI32($l0 + 728)) + ((($l5 * 3152) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t16 = namespace\__loadF64($l4 + 40);
F138::run(($l9 + 264) & 0xFFFFFFFF, $l18, $t16);
F139::run(($l9 + 440) & 0xFFFFFFFF, $l18);
namespace\__zero24($l9 + 240);
namespace\__storeI64($l9 + 232, 0);
namespace\__storeI64($l9 + 296, (namespace\__loadI64($l9 + 440)));
namespace\__storeI64($l9 + 304, (namespace\__loadI64($l9 + 448)));
namespace\__storeI64($l9 + 312, (namespace\__loadI64($l9 + 456)));
namespace\__storeI64($l9 + 320, (namespace\__loadI64($l9 + 464)));
$l19 = (F140::run(($l0 + 3024) & 0xFFFFFFFF, ($l9 + 232) & 0xFFFFFFFF));
$l20 = (namespace\__loadI32($l2 + 232));
$l21 = (namespace\__loadF64($l2 + 144));
$l22 = (namespace\__loadF64($l2 + 152));
$t25 = namespace\__loadF64($l2 + 160);
$t26 = namespace\__loadF64($l2 + 168);
$t27 = namespace\__loadF64($l2 + 176);
$t28 = namespace\__loadF64($l2 + 184);
$t29 = namespace\__loadF64($l2 + 192);
$t30 = namespace\__loadF64($l2 + 200);
$l23 = (F112::run(((int)(($l20 > 13))) & ((int)(namespace\__ltu64(((($l20 + 4294967282) & 0xFFFFFFFF)), $l1))), $l2, $l21, $l22, $t25, $t26, $t27, $t28, $t29, $t30, $l4));
$l24 = (namespace\__loadF64($l4 + 16));
$l25 = 0.0;
$l26 = 0.0;
$l10 = $l10 - $l14;
if (((((int)(($l10 >= (0.0)))) === 0))) { goto B110; }
$l26 = $l10;
if ((($l10 != (0.0)))) { goto B110; }
$l26 = 0.0;
B110:
$l10 = $l23 + $l24;
$l23 = (namespace\__loadF64($l2 + 216));
$t36 = namespace\__loadF64($l2 + 96);
$l24 = ($l15 & 1) ? $t36 : (0.0);
$t37 = namespace\__loadF64($l2 + 112);
$l27 = ($l26 - $l24) - (($l3 & 1) ? $t37 : (0.0));
if (((((int)(($l27 >= (0.0)))) === 0))) { goto B122; }
$l25 = $l27;
if ((($l27 != (0.0)))) { goto B122; }
$l25 = 0.0;
B122:
$l10 = $l10 + $l23;
$l3 = 0;
$l4 = 0;
if ((((namespace\__loadI64($l9 + 16)) !== 1))) { goto B137; }
$l3 = 0;
$l4 = 0;
$l15 = (namespace\__loadI32($l9 + 8));
if ((((namespace\__loadI328U($l15 + 106)) !== 1))) { goto B137; }
$l3 = 0;
$l4 = 0;
if ((((namespace\__loadI64((($l15 + 40) & 0xFFFFFFFF))) !== 0))) { goto B137; }
$l20 = (namespace\__loadI3216U($l15 + 104));
if (($l20)) { goto B153; }
$l3 = 0;
$l4 = 0;
goto B137;
B153:
$l3 = 0;
$l4 = 0;
$t49 = namespace\__loadI32($l15 + 84);
$t50 = namespace\__loadI32($l0 + 776);
if ((($t49 !== $t50))) { goto B137; }
$l3 = 0;
$l4 = 0;
if (((F149::run($l18)) & 1)) { goto B137; }
$l4 = (namespace\__loadI32($l15 + 100));
$t55 = namespace\__loadI64($l9 + 24);
namespace\f150($l15, 1, $t55);
namespace\__zero24($l9 + 8);
$l3 = $l20;
B137:
namespace\__storeF64($l9 + 216, $l26);
$l26 = $l10 - $l21;
$l10 = (namespace\__loadF64($l2 + 128));
namespace\__storeF64($l9 + 208, $l26 - $l10);
$l23 = (namespace\__loadF64($l2 + 208));
namespace\__storeF64($l9 + 200, $l14 + $l23);
$l21 = $l21 + $l22;
$t58 = namespace\__loadF64($l2 + 136);
namespace\__storeF64($l9 + 224, ($l10 + $l21) + $t58);
F141::run(($l9 + 328) & 0xFFFFFFFF, 1, ($l9 + 200) & 0xFFFFFFFF, $l5, $l19, $l4, $l3, ($l9 + 8) & 0xFFFFFFFF);
namespace\__storeF64($l9 + 192, $l21);
namespace\__storeF64($l9 + 184, $l25);
namespace\__storeF64($l9 + 176, $l26);
namespace\__storeF64($l9 + 168, $l23 + ($l14 + $l24));
$t59 = namespace\__loadI32($l0 + 3152);
$t60 = namespace\__loadI64($l0 + 3160);
$l5 = ($l0 + 4352) & 0xFFFFFFFF;
F142::run(($l9 + 328) & 0xFFFFFFFF, ($l9 + 168) & 0xFFFFFFFF, $t59, $t60, $l5);
$t61 = namespace\__loadI328U($l2 + 236);
if ((($l16 | $t61) & 1)) { goto B202; }
$l11 = (F143::run(($l9 + 328) & 0xFFFFFFFF, $l5));
$l12 = (namespace\__loadI64($l0 + 4360));
if ((!(($l11 ^ \PHP_INT_MIN) < ($l12 ^ \PHP_INT_MIN)))) { goto B68; }
$l3 = (namespace\__loadI32($l0 + 4352));
$l4 = (namespace\__loadI32($l2 + 224));
if ((((namespace\__loadI64($l0 + 4368)) !== 0))) { goto B216; }
namespace\__store24($l9 + 472, 0, $l12, $l3);
namespace\f144(($l9 + 472) & 0xFFFFFFFF, $l12, $l12, 2835302127);
$l3 = (namespace\__loadI32($l9 + 472));
$l12 = (namespace\__loadI64($l9 + 480));
namespace\__store24($l0 + 4352, (namespace\__loadI64($l9 + 488)), $l12, $l3);
B216:
namespace\__storeI32((($l3 + (namespace\__mul32((($l11 & 0xFFFFFFFF)), 696))) & 0xFFFFFFFF) + 664, $l4);
B202:
$l11 = (namespace\__loadI64($l2 + 88));
$t74 = namespace\__loadI64($l2 + 80);
if (((((($l11 < -6917529027641081856)) ? (((($l11 >> 56) & 255)) & 31) : $t74) === 0))) { goto B237; }
$l11 = (F143::run(($l9 + 328) & 0xFFFFFFFF, $l5));
$l12 = (namespace\__loadI64($l2 + 88));
namespace\__storeI64($l9 + 160, $l12);
namespace\__storeI64($l9 + 152, (namespace\__loadI64($l2 + 80)));
namespace\__storeI64($l9 + 144, (namespace\__loadI64($l2 + 72)));
if ((($l12 > 0))) { goto B253; }
if ((($l12 !== -5764607523034234880))) { goto B252; }
B253:
namespace\f115(($l9 + 144) & 0xFFFFFFFF);
B252:
$l12 = (namespace\__loadI64($l0 + 4360));
if ((!(($l11 ^ \PHP_INT_MIN) < ($l12 ^ \PHP_INT_MIN)))) { goto B67; }
$l3 = (namespace\__loadI32($l0 + 4352));
if ((((namespace\__loadI64($l0 + 4368)) !== 0))) { goto B267; }
namespace\__store24($l9 + 472, 0, $l12, $l3);
namespace\f144(($l9 + 472) & 0xFFFFFFFF, $l12, $l12, 2835302127);
$l3 = (namespace\__loadI32($l9 + 472));
$l12 = (namespace\__loadI64($l9 + 480));
namespace\__store24($l0 + 4352, (namespace\__loadI64($l9 + 488)), $l12, $l3);
B267:
$l4 = ($l3 + (namespace\__mul32((($l11 & 0xFFFFFFFF)), 696))) & 0xFFFFFFFF;
$l3 = ($l4 + 264) & 0xFFFFFFFF;
if ((((namespace\__loadI64($l4 + 280)) < 1))) { goto B288; }
namespace\f64($l3);
B288:
namespace\__storeI64($l3 + 16, (namespace\__loadI64($l9 + 160)));
namespace\__storeI64($l3 + 8, (namespace\__loadI64($l9 + 152)));
namespace\__storeI64($l3, (namespace\__loadI64($l9 + 144)));
B237:
$t95 = namespace\__loadI64($l0 + 736);
if ((!(($l17 ^ \PHP_INT_MIN) < ($t95 ^ \PHP_INT_MIN)))) { goto B66; }
$l3 = ((namespace\__loadI32($l0 + 728)) + ((($l17 * 3152) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if ((((namespace\__loadI328U($l3 + 3060)) === 0))) { goto B304; }
if ((((namespace\__loadI32($l3 + 3008)) === 2294967296))) { goto B304; }
$l11 = (F143::run(($l9 + 328) & 0xFFFFFFFF, $l5));
$l12 = (namespace\__loadI64($l0 + 4360));
if ((!(($l11 ^ \PHP_INT_MIN) < ($l12 ^ \PHP_INT_MIN)))) { goto B65; }
$l5 = (namespace\__loadI32($l0 + 4352));
$l4 = (namespace\__loadI32($l3 + 3008));
if ((((namespace\__loadI64($l0 + 4368)) !== 0))) { goto B323; }
namespace\__store24($l9 + 472, 0, $l12, $l5);
namespace\f144(($l9 + 472) & 0xFFFFFFFF, $l12, $l12, 2835302127);
$l5 = (namespace\__loadI32($l9 + 472));
$l12 = (namespace\__loadI64($l9 + 480));
namespace\__store24($l0 + 4352, (namespace\__loadI64($l9 + 488)), $l12, $l5);
B323:
namespace\__storeI32((($l5 + (namespace\__mul32((($l11 & 0xFFFFFFFF)), 696))) & 0xFFFFFFFF) + 656, $l4);
B304:
if (((((F151::run($l3)) & 1) === 0))) { goto B344; }
$l14 = (namespace\__loadF64($l9 + 440));
$l10 = 0.0;
$l21 = 0.0;
$t115 = namespace\__loadF64($l9 + 344);
$l26 = (namespace\__loadF64($l9 + 464));
$t117 = namespace\__loadF64($l9 + 448);
$l25 = ($t115 - $l26) - $t117;
if (((((int)(($l25 >= (0.0)))) === 0))) { goto B352; }
$l21 = $l25;
if ((($l25 != (0.0)))) { goto B352; }
$l21 = 0.0;
B352:
$l25 = (namespace\__loadF64($l9 + 336));
$l22 = (namespace\__loadF64($l9 + 328));
$t122 = namespace\__loadF64($l9 + 352);
$t123 = namespace\__loadF64($l9 + 456);
$l23 = ($t122 - $l14) - $t123;
if (((((int)(($l23 >= (0.0)))) === 0))) { goto B369; }
$l10 = $l23;
if ((($l23 != (0.0)))) { goto B369; }
$l10 = 0.0;
B369:
$l14 = $l25 + $l14;
$l26 = $l22 + $l26;
$l18 = ($l0 + 4520) & 0xFFFFFFFF;
$l17 = (F152::run($l3)) & 1;
$l4 = (namespace\__loadI32($l2 + 224));
$l12 = (namespace\__loadI64($l0 + 4528));
$l15 = (namespace\__loadI328U($l3 + 3128));
$l11 = 0;
$l5 = 0;
$l16 = (namespace\__loadI32($l0 + 4520));
$l3 = $l16;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l12 === $l11))) { goto B397; }
if ((((namespace\__loadI32($l3)) !== $l4))) { goto B402; }
$l23 = (namespace\__loadF64($l3 + 16));
$l24 = (namespace\__loadF64($l3 + 8));
$l25 = $l24;
if ((($l24 < $l26))) { goto B411; }
$l25 = $l24;
if ((($l26 != $l26))) { goto B411; }
$l25 = $l26;
if ((($l24 != $l26))) { goto B411; }
$l25 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l26))[1]) | (\unpack('q', \pack('e', $l24))[1]))))[1];
B411:
$l27 = (namespace\__loadF64($l3 + 24));
$l22 = $l23;
if ((($l23 < $l14))) { goto B425; }
$l22 = $l23;
if ((($l14 != $l14))) { goto B425; }
$l22 = $l14;
if ((($l23 != $l14))) { goto B425; }
$l22 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l14))[1]) | (\unpack('q', \pack('e', $l23))[1]))))[1];
B425:
$l28 = (namespace\__loadF64($l3 + 32));
$l24 = $l24 + $l27;
$l26 = $l26 + $l21;
if ((($l24 > $l26))) { goto B438; }
if ((($l26 != $l26))) { goto B438; }
if ((($l24 == $l26))) { goto B445; }
$l24 = $l26;
goto B438;
B445:
$l24 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l26))[1]) & (\unpack('q', \pack('e', $l24))[1]))))[1];
B438:
$l26 = $l23 + $l28;
$l14 = $l14 + $l10;
if ((($l26 > $l14))) { goto B453; }
if ((($l14 != $l14))) { goto B453; }
if ((($l26 == $l14))) { goto B460; }
$l26 = $l14;
goto B453;
B460:
$l26 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l14))[1]) & (\unpack('q', \pack('e', $l26))[1]))))[1];
B453:
if ((!(($l11 ^ \PHP_INT_MIN) < ($l12 ^ \PHP_INT_MIN)))) { goto B64; }
if ((((namespace\__loadI64($l0 + 4536)) !== 0))) { goto B470; }
namespace\__store24($l9 + 472, 0, $l12, $l16);
F153::run(($l9 + 472) & 0xFFFFFFFF, $l12, $l12);
$l16 = (namespace\__loadI32($l9 + 472));
$l11 = (namespace\__loadI64($l9 + 480));
namespace\__store24($l0 + 4520, (namespace\__loadI64($l9 + 488)), $l11, $l16);
B470:
$l10 = $l26 - $l22;
$l21 = $l24 - $l25;
$l3 = ($l16 + ((($l5 * 48) & 0xFFFFFFFF))) & 0xFFFFFFFF;
namespace\__storeI32($l3, $l4);
goto B396;
B402:
$l3 = ($l3 + 48) & 0xFFFFFFFF;
$l5 = ($l5 + 1) & 0xFFFFFFFF;
$l11 = (\is_int($v64 = $l11 + 1) ? $v64 : namespace\__add64($l11, 1));
continue 1;
}
B397:
$l3 = (namespace\f69($l18, 48, 2835302127));
namespace\__storeI32($l3, $l4);
$l25 = $l26;
$l22 = $l14;
B396:
namespace\__storeI328($l3 + 41, $l17);
namespace\__storeI328($l3 + 40, $l15);
namespace\__storeF64($l3 + 32, $l10);
namespace\__storeF64($l3 + 24, $l21);
namespace\__storeF64($l3 + 16, $l22);
namespace\__storeF64($l3 + 8, $l25);
B344:
namespace\__copy($__bloodpdfEngineM, ($l9 + 32) & 0xFFFFFFFF, ($l9 + 328) & 0xFFFFFFFF, 112);
namespace\f64(($l2 + 72) & 0xFFFFFFFF);
namespace\__fill($__bloodpdfEngineM, $l2, 0, 240);
namespace\f145((($l7 === 0)) ? $l8 : (((($l6 + (namespace\__mul32((($l7 & 0xFFFFFFFF)), 280))) & 0xFFFFFFFF) + 4294967256) & 0xFFFFFFFF), ($l9 + 32) & 0xFFFFFFFF);
$__bloodpdfEngineG0 = ($l9 + 496) & 0xFFFFFFFF;
return;
B69:
namespace\f48(1417651063, 20);
namespace\__trap();
B68:
namespace\f48(1417651063, 230);
namespace\__trap();
B67:
namespace\f48(1417651063, 249);
namespace\__trap();
B66:
namespace\f48(1417651063, 260);
namespace\__trap();
B65:
namespace\f48(1417651063, 284);
namespace\__trap();
B64:
namespace\f48(1417651063, 399);
namespace\__trap();
}
}
