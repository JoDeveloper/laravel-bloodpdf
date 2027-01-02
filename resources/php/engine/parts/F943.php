<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F943 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l10 = 0;
$l11 = 0.0;
$l12 = 0.0;
$l13 = 0.0;
$l14 = 0.0;
$l15 = 0.0;
$l16 = 0.0;
$l17 = 0.0;
$l18 = 0.0;
$l19 = 0.0;
$l20 = 0.0;
$l21 = 0.0;
$l22 = 0.0;
$l23 = 0.0;
$l24 = 0.0;
$l25 = 0.0;
$l26 = 0.0;
$l27 = 0;
$l28 = 0.0;
$l29 = 0.0;
$l30 = 0;
$l7 = ($__bloodpdfEngineG0 - 432) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l7;
$l8 = 0;
$l9 = (namespace\__loadI64($l5 + 64));
if ((!((1 ^ \PHP_INT_MIN) < ($l9 ^ \PHP_INT_MIN)))) { goto B27; }
$l10 = ($l0 + 8) & 0xFFFFFFFF;
$l11 = (namespace\__loadF64($l3));
$l12 = $l11 - $l6;
$l13 = (namespace\__loadF64($l3 + 8));
$l14 = $l4 - $l13;
$l15 = $l6 + $l14;
$l16 = (namespace\__loadF64($l3 + 16));
$l17 = $l6 + ($l11 + $l16);
$l18 = (namespace\__loadF64($l3 + 24));
$l19 = ($l14 - $l18) - $l6;
if ((((namespace\__loadI328U($l5)) === 0))) { goto B46; }
$l20 = (namespace\__loadF64($l5 + 96));
if ((($l20 <= (0.0001)))) { goto B27; }
$l21 = (namespace\__loadF64($l5 + 48));
$l22 = (namespace\__loadF64($l5 + 40));
$l23 = (namespace\__loadF64($l5 + 32));
$l24 = (namespace\__loadF64($l5 + 24));
$l25 = (namespace\__loadF64($l5 + 16));
$l26 = (namespace\__loadF64($l5 + 8));
$l16 = (namespace\__loadF64($l5 + 128));
$l11 = (($l16 > (0.0))) ? $l16 : (0.0);
$l16 = 1.0;
$l27 = (namespace\__loadI328U($l5 + 143));
if ((($l27 !== 1))) { goto B70; }
F944::run(($l7 + 320) & 0xFFFFFFFF, ($l5 + 8) & 0xFFFFFFFF);
if ((((namespace\__loadI328U($l7 + 320)) !== 1))) { goto B76; }
namespace\__copy($__bloodpdfEngineM, ($l7 + 384) & 0xFFFFFFFF, ((($l7 + 320) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF, 48);
$l16 = 1.0;
$t21 = namespace\__loadF64($l5 + 80);
$l14 = (namespace\__loadF64($l5 + 112));
$t23 = namespace\__loadF64($l5 + 88);
$l28 = (namespace\__loadF64($l5 + 120));
$t25 = F945::run($t21 - $l14, $t23 - $l28);
$l29 = ($l20 - $l11) - $t25;
if ((($l29 <= (0.0001)))) { goto B70; }
namespace\__storeF64($l7 + 368, $l17);
namespace\__storeF64($l7 + 352, $l12);
namespace\__storeF64($l7 + 336, $l17);
namespace\__storeF64($l7 + 320, $l12);
$l16 = $l13 - $l6;
namespace\__storeF64($l7 + 344, $l16);
namespace\__storeF64($l7 + 328, $l16);
$l6 = $l6 + ($l13 + $l18);
namespace\__storeF64($l7 + 376, $l6);
namespace\__storeF64($l7 + 360, $l6);
$l16 = 1.0;
$l30 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l3 = ((($l7 + 320) & 0xFFFFFFFF) + (((($l30 & 0xFFFFFFFF)) << (4 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l30 === 4))) { goto B107; }
$t28 = namespace\__loadF64($l3);
$t29 = namespace\__loadF64((($l3 + 8) & 0xFFFFFFFF));
F946::run($l7, ($l7 + 384) & 0xFFFFFFFF, $t28, $t29);
$l3 = ($l3 + 16) & 0xFFFFFFFF;
$l30 = (\is_int($v64 = $l30 + 1) ? $v64 : namespace\__add64($l30, 1));
$t30 = namespace\__loadF64($l7);
$t31 = namespace\__loadF64($l7 + 8);
$l6 = namespace\__fdiv(((F945::run($t30 - $l14, $t31 - $l28)) - $l11), $l29);
if ((($l16 > $l6))) { continue 1; }
if ((($l6 != $l6))) { continue 1; }
break;
}
$l16 = (($l16 == $l6)) ? (\unpack('e', \pack('q', ((\unpack('q', \pack('e', $l6))[1]) & (\unpack('q', \pack('e', $l16))[1]))))[1]) : $l6;
continue 1;
B107:
break;
}
if ((($l16 < (64.0)))) { goto B70; }
$l16 = 64.0;
goto B70;
B76:
$l16 = 1.0;
B70:
$t36 = namespace\__loadI32($l5 + 56);
F947::run(($l7 + 296) & 0xFFFFFFFF, $t36, $l9, $l27, $l20, $l16);
$l30 = (namespace\__loadI64($l7 + 304));
if ((((1 ^ \PHP_INT_MIN) < ($l30 ^ \PHP_INT_MIN)))) { goto B141; }
if ((((namespace\__loadI64($l7 + 312)) === 0))) { goto B27; }
namespace\f80((namespace\__loadI6432U($l7 + 296)));
goto B27;
B141:
$l3 = (namespace\__loadI32($l7 + 296));
$l8 = (F933::run($l1, $l3, $l30, 0));
$l6 = (namespace\__loadF64($l5 + 120));
namespace\__storeF64($l7 + 256, $l6);
$l18 = (namespace\__loadF64($l5 + 112));
namespace\__storeF64($l7 + 248, $l18);
namespace\__storeF64($l7 + 264, $l11);
namespace\__storeF64($l7 + 288, $l11 + (($l20 - $l11) * $l16));
$t46 = namespace\__loadF64($l5 + 88);
namespace\__storeF64($l7 + 280, $l6 + ($l16 * ($t46 - $l6)));
$t47 = namespace\__loadF64($l5 + 80);
namespace\__storeF64($l7 + 272, $l18 + ($l16 * ($t47 - $l18)));
$l5 = (F934::run($l1, 3, 0, ($l7 + 248) & 0xFFFFFFFF, 6, $l8));
$l27 = (namespace\__loadI32($l2 + 128));
namespace\__storeI32((namespace\f69(($l2 + 120) & 0xFFFFFFFF, 4, 3267729779)), $l5);
namespace\__storeF64($l7 + 240, $l4 - $l21);
namespace\__storeF64($l7 + 232, $l22);
namespace\__storeF64($l7 + 224, -$l23);
namespace\__storeF64($l7 + 216, $l24);
namespace\__storeF64($l7 + 208, -$l25);
namespace\__storeF64($l7 + 200, $l26);
$l8 = 1;
namespace\__storeI328($l7 + 192, 1);
F930::run(($l7 + 168) & 0xFFFFFFFF, $l1, $l2, $l3, $l30, 3, ($l7 + 248) & 0xFFFFFFFF, 6, $l12, $l19, $l17, $l15, ($l7 + 192) & 0xFFFFFFFF);
if ((((namespace\__loadI64($l7 + 312)) === 0))) { goto B184; }
namespace\f80($l3);
B184:
$l30 = (namespace\__loadI64($l7 + 168));
namespace\__copy($__bloodpdfEngineM, $l10, ($l7 + 192) & 0xFFFFFFFF, 56);
namespace\__storeI64($l0 + 80, $l30);
namespace\__storeI32($l0 + 88, $l27);
namespace\__storeI64($l0 + 64, (namespace\__loadI64($l7 + 176)));
namespace\__storeI64($l0 + 72, (namespace\__loadI64($l7 + 184)));
goto B27;
B46:
$l6 = (namespace\__loadF64($l5 + 80));
$l28 = ((namespace\__loadI328U($l5 + 137))) ? ($l16 * $l6) : $l6;
$l22 = $l11 + $l28;
$l20 = $l22;
$l6 = (namespace\__loadF64($l5 + 88));
$l29 = ((namespace\__loadI328U($l5 + 138))) ? ($l18 * $l6) : $l6;
$l23 = $l13 + $l29;
$l21 = $l23;
if (((namespace\__loadI328U($l5 + 144)))) { goto B213; }
$l6 = (namespace\__loadF64($l5 + 112));
if ((((namespace\__loadI328U($l5 + 136)) !== 1))) { goto B220; }
$l6 = $l16 * $l6;
$t65 = namespace\__loadF64($l5 + 120);
$l14 = $l18 * $t65;
goto B219;
B220:
$l14 = (namespace\__loadF64($l5 + 120));
B219:
$l21 = $l13 + $l14;
$l20 = $l11 + $l6;
B213:
$l3 = (namespace\__loadI328U($l5 + 142));
if ((($l3 !== 4))) { goto B236; }
$l6 = (namespace\__loadF64($l5 + 104));
$l27 = (namespace\__loadI328U($l5 + 140));
$l11 = ($l27) ? ($l18 * $l6) : $l6;
$l6 = (namespace\__loadF64($l5 + 96));
$l14 = $l16 * $l6;
$l3 = (namespace\__loadI328U($l5 + 139));
$l6 = ($l3) ? $l14 : $l6;
if ((((namespace\__loadI328U($l5 + 141)) === 0))) { goto B235; }
if ((($l3 === 0))) { goto B235; }
$l6 = ($l27) ? $l14 : $l6;
goto B235;
B236:
$l13 = \abs($l28);
$l6 = $l13;
$l14 = $l16 - $l28;
$l11 = \abs($l14);
if ((($l13 < $l11))) { goto B262; }
$l6 = $l13;
if ((($l14 != $l14))) { goto B262; }
$l6 = $l11;
if ((($l13 != $l11))) { goto B262; }
$l6 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l11))[1]) | (\unpack('q', \pack('e', $l13))[1]))))[1];
B262:
if ((($l13 > $l11))) { goto B275; }
if ((($l14 != $l14))) { goto B275; }
if ((($l13 == $l11))) { goto B280; }
$l13 = $l11;
goto B275;
B280:
$l13 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l11))[1]) & (\unpack('q', \pack('e', $l13))[1]))))[1];
B275:
$l14 = \abs($l29);
$l11 = $l14;
$l21 = $l18 - $l29;
$l20 = \abs($l21);
if ((($l14 < $l20))) { goto B290; }
$l11 = $l14;
if ((($l21 != $l21))) { goto B290; }
$l11 = $l20;
if ((($l14 != $l20))) { goto B290; }
$l11 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l20))[1]) | (\unpack('q', \pack('e', $l14))[1]))))[1];
B290:
if ((($l14 > $l20))) { goto B303; }
if ((($l21 != $l21))) { goto B303; }
if ((($l14 == $l20))) { goto B308; }
$l14 = $l20;
goto B303;
B308:
$l14 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l20))[1]) & (\unpack('q', \pack('e', $l14))[1]))))[1];
B303:
if ((((namespace\__loadI328U($l5 + 141)) === 0))) { goto B321; }
$t90 = $l3;
if ($t90 === 0) { goto B327; } elseif ($t90 === 1) { goto B326; } elseif ($t90 === 2) { goto B325; } elseif ($t90 === 3) { goto B328; } elseif ($t90 === 4) { goto B328; } else { goto B327; }
B328:
$l11 = (F945::run($l13, $l14));
goto B318;
B327:
if ((($l6 < $l11))) { goto B317; }
if ((($l11 != $l11))) { goto B317; }
if ((($l6 != $l11))) { goto B318; }
$l11 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l11))[1]) | (\unpack('q', \pack('e', $l6))[1]))))[1];
goto B318;
B326:
if ((($l13 > $l14))) { goto B320; }
if ((($l14 != $l14))) { goto B320; }
if ((($l13 == $l14))) { goto B349; }
$l11 = $l14;
$l6 = $l14;
goto B316;
B349:
$l11 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l14))[1]) & (\unpack('q', \pack('e', $l13))[1]))))[1];
goto B318;
B325:
$l11 = (F945::run($l6, $l11));
goto B318;
B321:
$l21 = $l23;
$l20 = $l22;
$t99 = $l3;
if ($t99 === 0) { goto B235; } elseif ($t99 === 1) { goto B366; } elseif ($t99 === 2) { goto B367; } elseif ($t99 === 3) { goto B365; } elseif ($t99 === 4) { goto B365; } else { goto B235; }
B367:
$l11 = $l11 * (1.4142135623730951);
$l6 = $l6 * (1.4142135623730951);
goto B316;
B366:
$l11 = $l14;
goto B319;
B365:
$l11 = $l14 * (1.4142135623730951);
$l6 = $l13 * (1.4142135623730951);
goto B316;
B320:
$l11 = $l13;
B319:
$l6 = $l13;
goto B316;
B318:
$l6 = $l11;
goto B316;
B317:
$l11 = $l6;
B316:
$l21 = $l23;
$l20 = $l22;
B235:
if ((((namespace\__loadI328U($l5 + 136)) !== 1))) { goto B396; }
$l14 = $l16;
if ((($l16 > $l18))) { goto B401; }
$l14 = $l16;
if ((($l18 != $l18))) { goto B401; }
$l14 = $l18;
if ((($l16 != $l18))) { goto B401; }
$l14 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l18))[1]) & (\unpack('q', \pack('e', $l16))[1]))))[1];
B401:
$t105 = namespace\__loadF64($l5 + 128);
$l13 = $l14 * $t105;
goto B395;
B396:
$l13 = (namespace\__loadF64($l5 + 128));
B395:
if ((($l6 <= (0.0001)))) { goto B27; }
if ((($l11 <= (0.0001)))) { goto B27; }
$l14 = 1.0;
$l3 = (namespace\__loadI328U($l5 + 143));
if ((($l3 !== 1))) { goto B424; }
$l24 = \abs($l28);
$l16 = $l16 - $l28;
$l14 = \abs($l16);
if ((($l24 > $l14))) { goto B429; }
if ((($l16 != $l16))) { goto B429; }
if ((($l24 == $l14))) { goto B437; }
$l24 = $l14;
goto B429;
B437:
$l24 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l14))[1]) & (\unpack('q', \pack('e', $l24))[1]))))[1];
B429:
$l16 = \abs($l29);
$l18 = $l18 - $l29;
$l14 = \abs($l18);
if ((($l16 > $l14))) { goto B445; }
if ((($l18 != $l18))) { goto B445; }
if ((($l16 == $l14))) { goto B453; }
$l16 = $l14;
goto B445;
B453:
$l16 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l14))[1]) & (\unpack('q', \pack('e', $l16))[1]))))[1];
B445:
$l14 = 1.0;
$l18 = (F945::run(namespace\__fdiv($l24, $l6), namespace\__fdiv($l16, $l11)));
if ((($l18 < (1.0)))) { goto B424; }
if ((($l18 != $l18))) { goto B424; }
$l14 = $l18;
if ((($l18 != (1.0)))) { goto B424; }
$l14 = 1.0;
B424:
$t121 = namespace\__loadI32($l5 + 56);
F947::run(($l7 + 144) & 0xFFFFFFFF, $t121, $l9, $l3, $l6, $l14);
$l30 = (namespace\__loadI64($l7 + 152));
if ((((1 ^ \PHP_INT_MIN) < ($l30 ^ \PHP_INT_MIN)))) { goto B475; }
if ((((namespace\__loadI64($l7 + 160)) === 0))) { goto B27; }
namespace\f80((namespace\__loadI6432U($l7 + 144)));
goto B27;
B475:
$l16 = $l4 - $l21;
$l4 = $l4 - $l23;
$l18 = namespace\__fdiv($l11, $l6);
$l3 = (int)(((\abs(($l18 + (-1.0)))) > (0.001)));
if ((($l3 === 0))) { goto B489; }
$l16 = $l4 + (namespace\__fdiv(($l16 - $l4), $l18));
B489:
$l5 = (namespace\__loadI32($l7 + 144));
$l8 = (F933::run($l1, $l5, $l30, 0));
namespace\__storeF64($l7 + 136, $l6 * $l14);
namespace\__storeF64($l7 + 120, $l22);
namespace\__storeF64($l7 + 104, $l16);
namespace\__storeF64($l7 + 96, $l20);
namespace\__storeF64($l7 + 112, (($l13 > (0.0))) ? $l13 : (0.0));
namespace\__storeF64($l7 + 128, $l4);
$l8 = (F934::run($l1, 3, 0, ($l7 + 96) & 0xFFFFFFFF, 6, $l8));
$l27 = (namespace\__loadI32($l2 + 128));
namespace\__storeI32((namespace\f69(($l2 + 120) & 0xFFFFFFFF, 4, 3267729779)), $l8);
namespace\__storeI64($l7 + 56, 0);
namespace\__storeI64($l7 + 48, 4607182418800017408);
namespace\__storeI328($l7 + 40, $l3);
namespace\__storeI64($l7 + 64, 0);
namespace\__storeF64($l7 + 88, $l4 * ((1.0) - $l18));
namespace\__storeI64($l7 + 80, 0);
namespace\__storeF64($l7 + 72, $l18);
F930::run(($l7 + 16) & 0xFFFFFFFF, $l1, $l2, $l5, $l30, 3, ($l7 + 96) & 0xFFFFFFFF, 6, $l12, $l19, $l17, $l15, ($l7 + 40) & 0xFFFFFFFF);
if ((((namespace\__loadI64($l7 + 160)) === 0))) { goto B520; }
namespace\f80($l5);
B520:
$l30 = (namespace\__loadI64($l7 + 16));
namespace\__copy($__bloodpdfEngineM, $l10, ($l7 + 40) & 0xFFFFFFFF, 56);
namespace\__storeI64($l0 + 80, $l30);
namespace\__storeI32($l0 + 88, $l27);
namespace\__storeI64($l0 + 64, (namespace\__loadI64($l7 + 24)));
namespace\__storeI64($l0 + 72, (namespace\__loadI64($l7 + 32)));
$l8 = 1;
B27:
namespace\__storeI328($l0, $l8);
$__bloodpdfEngineG0 = ($l7 + 432) & 0xFFFFFFFF;
}
}
