<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2488 {
public static function run($l0, $l1) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineG0;
$l3 = 0;
$l4 = 0;
$l5 = 0.0;
$l6 = 0;
$l7 = 0;
$l8 = 0.0;
$l9 = 0.0;
$l10 = 0.0;
$l11 = 0;
$l12 = 0.0;
$l13 = 0.0;
$l14 = 0;
$l15 = 0;
$l16 = 0;
$l17 = 0;
$l18 = 0;
$l19 = 0.0;
$l20 = 0;
$l21 = 0;
$l22 = 0;
$l23 = 0;
$l24 = 0;
$l25 = 0.0;
$l26 = 0.0;
$l27 = 0.0;
$l2 = ($__bloodpdfEngineG0 - 176) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
namespace\__zero24($l2 + 56);
$t0 = namespace\__loadI6432S($l1 + 52);
F2015::run(($l2 + 56) & 0xFFFFFFFF, $t0);
namespace\f98(($l2 + 56) & 0xFFFFFFFF, 1093889, 3);
$t1 = namespace\__loadI6432S($l1 + 56);
$t2 = namespace\__loadI6432S($l1 + 60);
$t3 = namespace\__loadI6432S($l1 + 64);
$t4 = namespace\__loadI6432S($l1 + 68);
F2014::run(($l2 + 56) & 0xFFFFFFFF, $t1, $t2, $t3, $t4);
namespace\f98(($l2 + 56) & 0xFFFFFFFF, 1097048, 4);
$l3 = (namespace\__loadI64((($l1 + 8) & 0xFFFFFFFF)));
if ((($l3 === 0))) { goto B42; }
namespace\__storeI64($l2 + 128, 0);
namespace\__storeI64($l2 + 136, 0);
namespace\__storeI64($l2 + 144, 0);
$l4 = (namespace\__loadI32($l1));
namespace\__storeI64($l2 + 152, 0);
namespace\__storeI64($l2 + 160, 0);
namespace\__storeI64($l2 + 168, 0);
$l5 = 0.0;
$l6 = 0;
$l7 = $l3;
$l1 = $l4;
$l8 = 0.0;
$l9 = 0.0;
$l10 = 0.0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l7 === 0))) { goto B71; }
$t10 = (namespace\__loadI328U($l1));
if ($t10 === 0) { goto B76; } elseif ($t10 === 1) { goto B75; } elseif ($t10 === 2) { goto B74; } elseif ($t10 === 3) { goto B77; } else { goto B76; }
B77:
if (((($l6 & 1) === 0))) { goto B82; }
F2495::run(($l2 + 128) & 0xFFFFFFFF, $l8, $l5, $l10, $l9);
B82:
$l6 = 0;
if ((((namespace\__loadI64($l2 + 136)) === 0))) { goto B64; }
$l11 = (namespace\f74(($l2 + 152) & 0xFFFFFFFF, 24, 1028080867));
namespace\__storeI64($l11 + 16, (namespace\__loadI64($l2 + 144)));
namespace\__storeI64($l11 + 8, (namespace\__loadI64($l2 + 136)));
namespace\__storeI64($l11, (namespace\__loadI64($l2 + 128)));
namespace\__storeI64($l2 + 128, 0);
namespace\__storeI64($l2 + 136, 0);
namespace\__storeI64($l2 + 144, 0);
goto B64;
B76:
$l5 = (namespace\__loadF64((($l1 + 16) & 0xFFFFFFFF)));
$l8 = (namespace\__loadF64((($l1 + 8) & 0xFFFFFFFF)));
$l6 = 1;
if (((((int)(((namespace\__loadI64($l2 + 136)) === 0))) === 0))) { goto B66; }
goto B65;
B75:
$l12 = (namespace\__loadF64((($l1 + 16) & 0xFFFFFFFF)));
$l13 = (namespace\__loadF64((($l1 + 8) & 0xFFFFFFFF)));
if (($l6 & 1)) { goto B68; }
$l6 = 0;
goto B67;
B74:
$l12 = (namespace\__loadF64((($l1 + 48) & 0xFFFFFFFF)));
$l13 = (namespace\__loadF64((($l1 + 40) & 0xFFFFFFFF)));
if (($l6 & 1)) { goto B70; }
$l6 = 0;
goto B69;
B71:
if ((((namespace\__loadI64($l2 + 136)) === 0))) { goto B133; }
$l1 = (namespace\f74(($l2 + 152) & 0xFFFFFFFF, 24, 1028080867));
namespace\__storeI64($l1 + 16, (namespace\__loadI64($l2 + 144)));
namespace\__storeI64($l1 + 8, (namespace\__loadI64($l2 + 136)));
namespace\__storeI64($l1, (namespace\__loadI64($l2 + 128)));
goto B132;
B133:
if ((((namespace\__loadI64($l2 + 144)) === 0))) { goto B132; }
namespace\f85((namespace\__loadI6432U($l2 + 128)));
B132:
$l14 = 0;
$l15 = 0;
$l1 = 0;
$l7 = 0;
$l16 = (namespace\__loadI64($l2 + 160));
if ((($l16 === 0))) { goto B157; }
namespace\f78(($l2 + 32) & 0xFFFFFFFF, 0, 0, 0, 8, $l16, 0, 1028080867);
$l1 = (namespace\__loadI32($l2 + 32));
$l7 = (namespace\__loadI64($l2 + 48));
$l15 = $l16;
B157:
namespace\__store24($l2 + 104, $l7, 0, $l1);
$l8 = 0.0;
$l17 = (namespace\__loadI32($l2 + 152));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l14 === $l15))) { goto B176; }
$l11 = ($l17 + (namespace\__mul32((($l14 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF;
$l7 = (namespace\__loadI64((($l11 + 8) & 0xFFFFFFFF)));
$l5 = 0.0;
$l6 = 56;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l7 === 0))) { goto B186; }
$l1 = ((namespace\__loadI32($l11)) + $l6) & 0xFFFFFFFF;
$t46 = namespace\__loadF64((($l1 + 4294967240) & 0xFFFFFFFF));
$t47 = namespace\__loadF64($l1);
$t48 = namespace\__loadF64((($l1 + 4294967248) & 0xFFFFFFFF));
$t49 = namespace\__loadF64((($l1 + 4294967288) & 0xFFFFFFFF));
$l5 = $l5 + (($t46 * $t47) - ($t48 * $t49));
$l7 = (\is_int($v64 = $l7 + -1) ? $v64 : namespace\__add64($l7, -1));
$l6 = ($l6 + 72) & 0xFFFFFFFF;
continue 1;
}
B186:
namespace\__storeF64((namespace\f74(($l2 + 104) & 0xFFFFFFFF, 8, 1028080867)), $l5);
$l8 = $l8 + $l5;
$l14 = (\is_int($v64 = $l14 + 1) ? $v64 : namespace\__add64($l14, 1));
continue 1;
}
B176:
$l18 = (int)(($l8 <= (0.0)));
$l19 = ($l18) ? (1.0) : (-1.0);
$l20 = (namespace\__loadI32($l2 + 104));
$l21 = (namespace\__loadI64($l2 + 112));
$l14 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l14 === $l16))) { goto B225; }
if ((($l14 !== $l21))) { goto B224; }
namespace\f48(514040433, 186);
namespace\__trap();
B225:
if ((((namespace\__loadI64($l2 + 120)) === 0))) { goto B233; }
namespace\f85($l20);
B233:
$t57 = namespace\__loadI64($l2 + 168);
F2496::run($l17, $l16, $t57);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l3 === 0))) { goto B223; }
$t60 = (namespace\__loadI328U($l4));
if ($t60 === 0) { goto B249; } elseif ($t60 === 1) { goto B248; } elseif ($t60 === 2) { goto B247; } elseif ($t60 === 3) { goto B246; } else { goto B249; }
B249:
$t61 = namespace\__loadF64((($l4 + 8) & 0xFFFFFFFF));
$t62 = namespace\__loadF64((($l4 + 16) & 0xFFFFFFFF));
F1444::run(($l2 + 56) & 0xFFFFFFFF, $t61, $t62, 1244352);
goto B245;
B248:
$t63 = namespace\__loadF64((($l4 + 8) & 0xFFFFFFFF));
$t64 = namespace\__loadF64((($l4 + 16) & 0xFFFFFFFF));
F1444::run(($l2 + 56) & 0xFFFFFFFF, $t63, $t64, 1244184);
goto B245;
B247:
$l5 = (namespace\__loadF64((($l4 + 48) & 0xFFFFFFFF)));
$l8 = (namespace\__loadF64((($l4 + 40) & 0xFFFFFFFF)));
$l13 = (namespace\__loadF64((($l4 + 32) & 0xFFFFFFFF)));
$l12 = (namespace\__loadF64((($l4 + 24) & 0xFFFFFFFF)));
$t69 = namespace\__loadF64((($l4 + 8) & 0xFFFFFFFF));
$t70 = namespace\__loadF64((($l4 + 16) & 0xFFFFFFFF));
F1444::run(($l2 + 56) & 0xFFFFFFFF, $t69, $t70, 1244232);
F1444::run(($l2 + 56) & 0xFFFFFFFF, $l12, $l13, 1244232);
F1444::run(($l2 + 56) & 0xFFFFFFFF, $l8, $l5, 1244280);
goto B245;
B246:
namespace\f98(($l2 + 56) & 0xFFFFFFFF, 1094152, 2);
B245:
$l3 = (\is_int($v64 = $l3 + -1) ? $v64 : namespace\__add64($l3, -1));
$l4 = ($l4 + 56) & 0xFFFFFFFF;
continue 1;
}
B224:
$l1 = ($l14 & 0xFFFFFFFF);
$l5 = (namespace\__loadF64((($l20 + (($l1 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)));
if ((($l18 === 0))) { goto B290; }
$l22 = (int)(($l5 <= (0.0)));
goto B289;
B290:
$l22 = 0;
if (((((int)(($l5 >= (0.0)))) === 0))) { goto B289; }
$l22 = 1;
B289:
$l23 = ($l17 + ((($l1 * 24) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l24 = ($l23 + 8) & 0xFFFFFFFF;
$l15 = (namespace\__loadI64($l24));
if (((((int)(($l15 === 0))) === 0))) { goto B302; }
$l7 = 0;
$l1 = 0;
goto B301;
B302:
namespace\f78(($l2 + 8) & 0xFFFFFFFF, 0, 0, 0, 72, $l15, 0, 1028080867);
$l1 = (namespace\__loadI32($l2 + 8));
$l7 = (namespace\__loadI64($l2 + 24));
B301:
$l14 = (\is_int($v64 = $l14 + 1) ? $v64 : namespace\__add64($l14, 1));
namespace\__store24($l2 + 80, $l7, 0, $l1);
$l7 = (\is_int($v64 = $l15 + -1) ? $v64 : namespace\__add64($l15, -1));
$l6 = ((namespace\__mul32((($l15 & 0xFFFFFFFF)), 72)) + 4294967224) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l7 === -1))) { goto B326; }
$t79 = namespace\__loadI64($l24);
if ((!(($l7 ^ \PHP_INT_MIN) < ($t79 ^ \PHP_INT_MIN)))) { goto B222; }
$l1 = ((namespace\__loadI32($l23)) + $l6) & 0xFFFFFFFF;
if ((((namespace\__loadI328U((($l1 + 64) & 0xFFFFFFFF))) === 1))) { goto B335; }
$l5 = 0.0;
$l11 = 0;
$l8 = 0.0;
$l13 = 0.0;
$l12 = 0.0;
goto B334;
B335:
$l12 = (namespace\__loadF64((($l1 + 24) & 0xFFFFFFFF)));
$l13 = (namespace\__loadF64((($l1 + 16) & 0xFFFFFFFF)));
$l8 = (namespace\__loadF64((($l1 + 40) & 0xFFFFFFFF)));
$l5 = (namespace\__loadF64((($l1 + 32) & 0xFFFFFFFF)));
$l11 = 1;
B334:
$l9 = (namespace\__loadF64((($l1 + 48) & 0xFFFFFFFF)));
$l10 = (namespace\__loadF64((($l1 + 56) & 0xFFFFFFFF)));
$l25 = (namespace\__loadF64((($l1 + 8) & 0xFFFFFFFF)));
$l26 = (namespace\__loadF64($l1));
$l1 = (namespace\f74(($l2 + 80) & 0xFFFFFFFF, 72, 1028080867));
namespace\__storeI328($l1 + 64, $l11);
namespace\__storeF64($l1 + 56, $l25);
namespace\__storeF64($l1 + 48, $l26);
namespace\__storeF64($l1 + 40, $l12);
namespace\__storeF64($l1 + 32, $l13);
namespace\__storeF64($l1 + 24, $l8);
namespace\__storeF64($l1 + 16, $l5);
namespace\__storeF64($l1 + 8, $l10);
namespace\__storeF64($l1, $l9);
$l6 = ($l6 + 4294967224) & 0xFFFFFFFF;
$l7 = (\is_int($v64 = $l7 + -1) ? $v64 : namespace\__add64($l7, -1));
continue 1;
}
B326:
if (($l22)) { goto B221; }
$l1 = (namespace\__loadI32($l2 + 80));
$l7 = (namespace\__loadI64($l2 + 88));
F2497::run(($l2 + 56) & 0xFFFFFFFF, (($l7 === 0)) ? 1298688 : $l1, $l7, $l19);
if (((((int)(((namespace\__loadI64($l2 + 96)) === 0))) === 0))) { goto B220; }
goto B219;
B223:
namespace\f98(($l2 + 56) & 0xFFFFFFFF, 1094205, 2);
goto B42;
B222:
namespace\f48(514040433, 226);
namespace\__trap();
B221:
$t98 = namespace\__loadI32($l23);
$l7 = (namespace\__loadI64($l24));
F2497::run(($l2 + 56) & 0xFFFFFFFF, (($l7 === 0)) ? 1298688 : $t98, $l7, $l19);
$l1 = (namespace\__loadI32($l2 + 80));
$l7 = (namespace\__loadI64($l2 + 88));
F2497::run(($l2 + 56) & 0xFFFFFFFF, (($l7 === 0)) ? 1298688 : $l1, $l7, $l19);
if ((((namespace\__loadI64($l2 + 96)) === 0))) { continue 1; }
namespace\f85($l1);
continue 1;
B220:
namespace\f85($l1);
B219:
$t104 = namespace\__loadI32($l23);
$l7 = (namespace\__loadI64($l24));
F2497::run(($l2 + 56) & 0xFFFFFFFF, (($l7 === 0)) ? 1298688 : $t104, $l7, $l19);
continue 1;
}
B70:
$l25 = (namespace\__loadF64((($l1 + 8) & 0xFFFFFFFF)));
$l26 = (namespace\__loadF64((($l1 + 16) & 0xFFFFFFFF)));
$l19 = (namespace\__loadF64((($l1 + 24) & 0xFFFFFFFF)));
$l27 = (namespace\__loadF64((($l1 + 32) & 0xFFFFFFFF)));
$l11 = (F280::run(($l2 + 128) & 0xFFFFFFFF, 72, 1028080867));
namespace\__storeF64($l11 + 56, $l12);
namespace\__storeF64($l11 + 48, $l13);
namespace\__storeF64($l11 + 40, $l27);
namespace\__storeF64($l11 + 32, $l19);
namespace\__storeF64($l11 + 24, $l26);
namespace\__storeF64($l11 + 16, $l25);
namespace\__storeF64($l11 + 8, $l5);
namespace\__storeF64($l11, $l8);
$l6 = 1;
namespace\__storeI328($l11 + 64, 1);
$t111 = namespace\__loadI64($l2 + 136);
namespace\__storeI64($l2 + 136, (\is_int($v64 = $t111 + 1) ? $v64 : namespace\__add64($t111, 1)));
B69:
$l5 = $l12;
$l8 = $l13;
goto B64;
B68:
F2495::run(($l2 + 128) & 0xFFFFFFFF, $l8, $l5, $l13, $l12);
$l6 = 1;
B67:
$l5 = $l12;
$l8 = $l13;
goto B64;
B66:
$l11 = (namespace\f74(($l2 + 152) & 0xFFFFFFFF, 24, 1028080867));
namespace\__storeI64($l11 + 16, (namespace\__loadI64($l2 + 144)));
namespace\__storeI64($l11 + 8, (namespace\__loadI64($l2 + 136)));
namespace\__storeI64($l11, (namespace\__loadI64($l2 + 128)));
namespace\__storeI64($l2 + 128, 0);
namespace\__storeI64($l2 + 136, 0);
namespace\__storeI64($l2 + 144, 0);
B65:
$l9 = $l5;
$l10 = $l8;
B64:
$l7 = (\is_int($v64 = $l7 + -1) ? $v64 : namespace\__add64($l7, -1));
$l1 = ($l1 + 56) & 0xFFFFFFFF;
continue 1;
}
B42:
$l6 = (namespace\__loadI32($l2 + 56));
$l7 = (namespace\__loadI64($l2 + 64));
$l1 = (F1124::run($l0, 1097352, 0, (($l7 === 0)) ? 1298688 : $l6, $l7, 1));
if ((((namespace\__loadI64($l2 + 72)) === 0))) { goto B484; }
namespace\f85($l6);
B484:
$__bloodpdfEngineG0 = ($l2 + 176) & 0xFFFFFFFF;
return $l1;
}
}
