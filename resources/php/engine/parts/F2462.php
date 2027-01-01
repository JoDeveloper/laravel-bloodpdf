<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2462 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l6 = 0;
$l7 = 0;
$l8 = 0.0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l13 = 0;
$l14 = 0;
$l15 = 0;
$l4 = ($__bloodpdfEngineG0 - 464) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
$l5 = (namespace\__loadI64($l0 + 392));
$t1 = namespace\__loadI64($l0 + 384);
if (((((($l5 < -6917529027641081856)) ? (((($l5 >> 56) & 255)) & 31) : $t1) === 0))) { goto B15; }
$l6 = ($l0 + 376) & 0xFFFFFFFF;
F1891::run(($l4 + 368) & 0xFFFFFFFF, $l6);
$l5 = (namespace\__loadI64($l0 + 368));
$t4 = namespace\__loadI64($l0 + 360);
$l7 = (($l5 < -6917529027641081856)) ? (((($l5 >> 56) & 255)) & 31) : $t4;
if ((($l7 === 0))) { goto B25; }
$l8 = (namespace\__loadF64($l0 + 440));
$l9 = 0;
namespace\__storeI64($l4 + 128, 0);
namespace\__storeI64($l4 + 136, 0);
namespace\__storeI64($l4 + 144, 0);
$l10 = ($l0 + 352) & 0xFFFFFFFF;
$t7 = namespace\__loadI32($l0 + 352);
$l11 = (($l5 < -6917529027641081856)) ? $l10 : $t7;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((!(($l9 ^ \PHP_INT_MIN) < ($l7 ^ \PHP_INT_MIN)))) { goto B24; }
$l12 = ($l11 + (($l9 & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l5 = $l9;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l7 === $l5))) { goto B24; }
$l13 = (namespace\__loadI648U($l12));
if ((((32 ^ \PHP_INT_MIN) < ($l13 ^ \PHP_INT_MIN)))) { goto B52; }
if (((((namespace\__shru64(4294981120, $l13)) & 0xFFFFFFFF)) & 1)) { goto B51; }
B52:
$l9 = ((($l5 ^ \PHP_INT_MIN) < ($l7 ^ \PHP_INT_MIN))) ? $l7 : $l5;
$l13 = $l5;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((!(($l13 ^ \PHP_INT_MIN) < ($l7 ^ \PHP_INT_MIN)))) { goto B65; }
$l14 = (namespace\__loadI648U($l12));
if ((((32 ^ \PHP_INT_MIN) < ($l14 ^ \PHP_INT_MIN)))) { goto B64; }
if (((((((namespace\__shru64(4294981120, $l14)) & 0xFFFFFFFF)) & 1) === 0))) { goto B64; }
$l9 = $l13;
B65:
namespace\f521(($l4 + 104) & 0xFFFFFFFF, $l10, $l5, $l9, 0, 3048749963);
$l5 = (namespace\__loadI64($l4 + 104));
$l13 = (namespace\__loadI64($l4 + 112));
$l14 = (namespace\__loadI64($l4 + 120));
$l12 = (namespace\f74(($l4 + 128) & 0xFFFFFFFF, 24, 3048749963));
namespace\__storeI64($l12 + 16, $l14);
namespace\__storeI64($l12 + 8, $l13);
namespace\__storeI64($l12, $l5);
continue 3;
B64:
$l12 = ($l12 + 1) & 0xFFFFFFFF;
$l13 = (\is_int($v64 = $l13 + 1) ? $v64 : namespace\__add64($l13, 1));
continue 1;
}
B51:
$l12 = ($l12 + 1) & 0xFFFFFFFF;
$l5 = (\is_int($v64 = $l5 + 1) ? $v64 : namespace\__add64($l5, 1));
continue 1;
}
break;
}
B25:
F1429::run(($l4 + 128) & 0xFFFFFFFF, $l0, ($l4 + 368) & 0xFFFFFFFF);
namespace\__copy($__bloodpdfEngineM, $l0, ($l4 + 128) & 0xFFFFFFFF, 48);
goto B23;
B24:
$l7 = 0;
$l12 = (namespace\__loadI32($l4 + 128));
$l14 = (namespace\__loadI64($l4 + 136));
if ((($l14 !== 0))) { goto B110; }
$t24 = namespace\__loadI64($l4 + 144);
namespace\f344($l12, 0, $t24);
$l1 = 0.0;
$l2 = 0.0;
goto B109;
B110:
F1744::run(($l4 + 80) & 0xFFFFFFFF, $l12);
$l10 = 0;
namespace\__storeI32($l4 + 444, 0);
$l13 = (namespace\__loadI64($l4 + 96));
namespace\__storeI64($l4 + 456, $l13);
$l9 = (namespace\__loadI64($l4 + 88));
namespace\__storeI64($l4 + 448, $l9);
$l15 = (namespace\__loadI32($l4 + 80));
namespace\__storeI32($l4 + 440, $l15);
$l11 = 1097352;
$l5 = 0;
if ((($l14 === 1))) { goto B135; }
F1744::run(($l4 + 56) & 0xFFFFFFFF, ($l12 + 24) & 0xFFFFFFFF);
$l5 = (namespace\__loadI64($l4 + 72));
$l7 = (namespace\__loadI64($l4 + 64));
$l11 = (namespace\__loadI32($l4 + 56));
B135:
namespace\__store24($l4 + 416, $l5, $l7, $l11);
$l9 = namespace\__add64(((($l13 < -6917529027641081856)) ? (((($l13 >> 56) & 255)) & 31) : $l9), -3);
if ((((3 ^ \PHP_INT_MIN) < ($l9 ^ \PHP_INT_MIN)))) { goto B152; }
$t33 = ($l9 & 0xFFFFFFFF);
if ($t33 === 0) { goto B162; } elseif ($t33 === 1) { goto B159; } elseif ($t33 === 2) { goto B157; } elseif ($t33 === 3) { goto B161; } else { goto B162; }
B162:
if (((namespace\f21((($l13 < -6917529027641081856)) ? (($l4 + 440) & 0xFFFFFFFF) : $l15, 1054172, 3)))) { goto B152; }
$l2 = 0.0;
goto B160;
B161:
$l10 = (($l13 < -6917529027641081856)) ? (($l4 + 440) & 0xFFFFFFFF) : $l15;
if (((namespace\f21($l10, 1055137, 6)))) { goto B158; }
B160:
if ((($l13 < 1))) { goto B177; }
namespace\f64(($l4 + 440) & 0xFFFFFFFF);
B177:
$l7 = (($l5 < -6917529027641081856)) ? (((($l5 >> 56) & 255)) & 31) : $l7;
$l13 = (\is_int($v64 = $l7 + -4) ? $v64 : namespace\__add64($l7, -4));
if ((((2 ^ \PHP_INT_MIN) < ($l13 ^ \PHP_INT_MIN)))) { goto B184; }
$t40 = ($l13 & 0xFFFFFFFF);
if ($t40 === 0) { goto B189; } elseif ($t40 === 1) { goto B191; } elseif ($t40 === 2) { goto B190; } else { goto B189; }
B191:
if (((namespace\f21((($l5 < -6917529027641081856)) ? (($l4 + 416) & 0xFFFFFFFF) : $l11, 1051657, 5)))) { goto B184; }
if ((($l5 < 1))) { goto B198; }
namespace\f64(($l4 + 416) & 0xFFFFFFFF);
B198:
$t44 = namespace\__loadI64($l4 + 144);
namespace\f344($l12, $l14, $t44);
goto B109;
B190:
if (((namespace\f21((($l5 < -6917529027641081856)) ? (($l4 + 416) & 0xFFFFFFFF) : $l11, 1053570, 6)))) { goto B184; }
if ((($l5 < 1))) { goto B183; }
namespace\f64(($l4 + 416) & 0xFFFFFFFF);
goto B183;
B189:
if ((((namespace\__loadI32(((($l5 < -6917529027641081856)) ? (($l4 + 416) & 0xFFFFFFFF) : $l11))) === 1952867692))) { goto B150; }
B184:
if ((($l5 < 1))) { goto B219; }
namespace\f64(($l4 + 416) & 0xFFFFFFFF);
B219:
if ((($l7 !== 0))) { goto B182; }
B183:
$t52 = namespace\__loadI64($l4 + 144);
namespace\f344($l12, $l14, $t52);
$l1 = $l1 * (0.5);
goto B109;
B182:
if ((($l14 === 1))) { goto B156; }
F1982::run(($l4 + 40) & 0xFFFFFFFF, ($l12 + 24) & 0xFFFFFFFF, $l1, $l8, $l3);
$l1 = (namespace\__loadF64($l4 + 48));
$l5 = (namespace\__loadI64($l4 + 40));
$t56 = namespace\__loadI64($l4 + 144);
namespace\f344($l12, $l14, $t56);
$l1 = (($l5 === 0)) ? (0.0) : $l1;
goto B109;
B159:
if ((((namespace\__loadI32(((($l13 < -6917529027641081856)) ? (($l4 + 440) & 0xFFFFFFFF) : $l15))) !== 1952867692))) { goto B152; }
$l1 = 0.0;
if ((($l13 < 1))) { goto B151; }
namespace\f64(($l4 + 440) & 0xFFFFFFFF);
goto B151;
B158:
$l10 = (int)(((namespace\f21($l10, 1053570, 6)) === 0));
goto B152;
B157:
if (((namespace\f21((($l13 < -6917529027641081856)) ? (($l4 + 440) & 0xFFFFFFFF) : $l15, 1051657, 5)))) { goto B152; }
if ((($l13 < 1))) { goto B151; }
namespace\f64(($l4 + 440) & 0xFFFFFFFF);
goto B151;
B156:
namespace\f48(1524374981, 149);
namespace\__trap();
B152:
if ((($l13 < 1))) { goto B268; }
namespace\f64(($l4 + 440) & 0xFFFFFFFF);
B268:
if ((($l10 === 0))) { goto B273; }
$l1 = $l1 * (0.5);
goto B151;
B273:
F1982::run(($l4 + 24) & 0xFFFFFFFF, $l12, $l1, $l8, $l3);
$t66 = namespace\__loadF64($l4 + 32);
$l1 = (((namespace\__loadI64($l4 + 24)) === 0)) ? (0.0) : $t66;
B151:
$l10 = 0;
$l13 = (($l5 < -6917529027641081856)) ? (((($l5 >> 56) & 255)) & 31) : $l7;
if ((((6 ^ \PHP_INT_MIN) < ($l13 ^ \PHP_INT_MIN)))) { goto B285; }
$t69 = ($l13 & 0xFFFFFFFF);
if ($t69 === 0) { goto B291; } elseif ($t69 === 1) { goto B285; } elseif ($t69 === 2) { goto B285; } elseif ($t69 === 3) { goto B289; } elseif ($t69 === 4) { goto B285; } elseif ($t69 === 5) { goto B285; } elseif ($t69 === 6) { goto B292; } else { goto B291; }
B292:
$l11 = (($l5 < -6917529027641081856)) ? (($l4 + 416) & 0xFFFFFFFF) : $l11;
if (((namespace\f21($l11, 1053570, 6)))) { goto B290; }
B291:
if ((($l5 < 1))) { goto B301; }
namespace\f64(($l4 + 416) & 0xFFFFFFFF);
B301:
$t73 = namespace\__loadI64($l4 + 144);
namespace\f344($l12, $l14, $t73);
$l2 = $l2 * (0.5);
goto B109;
B290:
$l10 = (int)(((namespace\f21($l11, 1055137, 6)) === 0));
goto B285;
B289:
if (((namespace\f21((($l5 < -6917529027641081856)) ? (($l4 + 416) & 0xFFFFFFFF) : $l11, 1054172, 3)))) { goto B285; }
if ((($l5 < 1))) { goto B318; }
namespace\f64(($l4 + 416) & 0xFFFFFFFF);
B318:
$t78 = namespace\__loadI64($l4 + 144);
namespace\f344($l12, $l14, $t78);
$l2 = 0.0;
goto B109;
B285:
if ((($l5 < 1))) { goto B328; }
namespace\f64(($l4 + 416) & 0xFFFFFFFF);
B328:
if ((($l10 === 0))) { goto B333; }
$t81 = namespace\__loadI64($l4 + 144);
namespace\f344($l12, $l14, $t81);
goto B109;
B333:
if ((($l14 === 1))) { goto B340; }
F1982::run(($l4 + 8) & 0xFFFFFFFF, ($l12 + 24) & 0xFFFFFFFF, $l2, $l8, $l3);
$l2 = (namespace\__loadF64($l4 + 16));
$l5 = (namespace\__loadI64($l4 + 8));
$t85 = namespace\__loadI64($l4 + 144);
namespace\f344($l12, $l14, $t85);
$l2 = (($l5 === 0)) ? (0.0) : $l2;
goto B109;
B340:
namespace\f48(1524374981, 225);
namespace\__trap();
B150:
if ((($l5 < 1))) { goto B356; }
namespace\f64(($l4 + 416) & 0xFFFFFFFF);
B356:
$t87 = namespace\__loadI64($l4 + 144);
namespace\f344($l12, $l14, $t87);
$l1 = 0.0;
B109:
if ((($l1 != (0.0)))) { goto B365; }
if ((($l2 != (0.0)))) { goto B365; }
F1429::run(($l4 + 128) & 0xFFFFFFFF, $l0, ($l4 + 368) & 0xFFFFFFFF);
namespace\__copy($__bloodpdfEngineM, $l0, ($l4 + 128) & 0xFFFFFFFF, 48);
goto B23;
B365:
namespace\__storeI64($l4 + 232, 0);
namespace\__storeI64($l4 + 224, 4607182418800017408);
namespace\__storeI64($l4 + 240, 0);
namespace\__storeI64($l4 + 248, 4607182418800017408);
namespace\__storeI64($l4 + 280, 0);
namespace\__storeI64($l4 + 272, 4607182418800017408);
namespace\__storeI64($l4 + 288, 0);
namespace\__storeI64($l4 + 296, 4607182418800017408);
namespace\__storeF64($l4 + 264, $l2);
namespace\__storeF64($l4 + 312, -$l2);
namespace\__storeF64($l4 + 256, $l1);
namespace\__storeF64($l4 + 304, -$l1);
F1429::run(($l4 + 176) & 0xFFFFFFFF, ($l4 + 368) & 0xFFFFFFFF, ($l4 + 272) & 0xFFFFFFFF);
F1429::run(($l4 + 320) & 0xFFFFFFFF, ($l4 + 224) & 0xFFFFFFFF, ($l4 + 176) & 0xFFFFFFFF);
F1429::run(($l4 + 128) & 0xFFFFFFFF, $l0, ($l4 + 320) & 0xFFFFFFFF);
namespace\__copy($__bloodpdfEngineM, $l0, ($l4 + 128) & 0xFFFFFFFF, 48);
B23:
if ((((namespace\__loadI64($l0 + 392)) < 1))) { goto B391; }
namespace\f64($l6);
B391:
namespace\__storeI64($l0 + 380, 0);
namespace\__storeI32($l0 + 376, 1097352);
namespace\__storeI64($l0 + 388, 0);
namespace\__storeI32($l0 + 396, 0);
B15:
$__bloodpdfEngineG0 = ($l4 + 464) & 0xFFFFFFFF;
}
}
