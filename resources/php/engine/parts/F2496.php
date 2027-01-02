<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2496 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9, $l10) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l12 = 0.0;
$l13 = 0.0;
$l14 = 0;
$l15 = 0;
$l16 = 0;
$l17 = 0;
$l18 = 0;
$l19 = 0;
$l20 = 0.0;
$l11 = ($__bloodpdfEngineG0 - 3472) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l11;
F1022::run(($l11 + 320) & 0xFFFFFFFF, $l1);
namespace\__storeI64($l11 + 264, 0);
namespace\__storeF64($l11 + 240, $l7);
namespace\__storeF64($l11 + 232, $l6);
namespace\__storeF64($l11 + 224, $l4);
namespace\__storeI64($l11 + 272, 0);
namespace\__storeI64($l11 + 296, 0);
namespace\__storeF64($l11 + 288, $l5);
namespace\__storeI64($l11 + 304, 0);
namespace\__storeI328($l11 + 312, 0);
$l12 = (namespace\__loadF64($l1 + 2832));
namespace\__storeF64($l11 + 248, $l12);
namespace\__storeF64($l11 + 216, $l12);
namespace\__storeF64($l11 + 256, $l12 * (0.5));
$l13 = (namespace\__loadF64($l1 + 2840));
$l13 = ((namespace\__loadI328U($l1 + 3074))) ? ($l12 * $l13) : $l13;
namespace\__storeF64($l11 + 280, $l13);
$l14 = $l8 & 1;
$l15 = $l9 & 255;
$l16 = $l3;
$l17 = $l2;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l16 !== 0))) { goto B40; }
$l14 = $l8 & 1;
$l15 = $l9 & 255;
$l16 = $l3;
$l17 = $l2;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l16 === 0))) { goto B47; }
$l18 = (namespace\__loadI328U((($l17 + 72) & 0xFFFFFFFF)));
if ((($l14 === 0))) { goto B56; }
if ((($l18 === 0))) { goto B55; }
if ((($l18 === 6))) { goto B55; }
goto B54;
B56:
if ((($l18 < $l15))) { goto B55; }
if ((($l18 !== $l15))) { goto B54; }
if ((((namespace\__loadI32((($l17 + 48) & 0xFFFFFFFF))) >= $l10))) { goto B54; }
B55:
$l19 = (namespace\__loadI64((($l17 + 16) & 0xFFFFFFFF)));
$t14 = namespace\__loadI64((($l17 + 8) & 0xFFFFFFFF));
$l18 = (int)(($l19 < -6917529027641081856));
$l19 = ($l18) ? (((($l19 >> 56) & 255)) & 31) : $t14;
if ((($l19 !== 4))) { goto B74; }
$t16 = namespace\__loadI32($l17);
if ((((namespace\f21(($l18) ? $l17 : $t16, 1051054, 4)) === 0))) { goto B73; }
B74:
if (((((F2490::run($l17)) & 1) === 0))) { goto B54; }
if ((($l19 !== 12))) { goto B73; }
$t22 = namespace\__loadI32($l17);
if ((((namespace\f21(($l18) ? $l17 : $t22, 1058681, 12)) === 0))) { goto B54; }
B73:
$t25 = F2006::run(($l11 + 320) & 0xFFFFFFFF, $l1, $l17, ($l17 + 24) & 0xFFFFFFFF, ($l11 + 216) & 0xFFFFFFFF);
B54:
$l16 = (\is_int($v64 = $l16 + -1) ? $v64 : namespace\__add64($l16, -1));
$l17 = ($l17 + 80) & 0xFFFFFFFF;
continue 1;
}
B47:
$t26 = namespace\__loadI32($l11 + 2296);
$l16 = (namespace\__loadI64($l11 + 2304));
$l17 = (F2492::run((($l16 === 0)) ? 1299584 : $t26, $l16));
namespace\__storeI64($l11 + 160, 0);
namespace\__storeF64($l11 + 144, $l12);
namespace\__storeF64($l11 + 136, $l7);
namespace\__storeF64($l11 + 128, $l6);
namespace\__storeF64($l11 + 120, $l4);
namespace\__storeI64($l11 + 168, 0);
namespace\__storeI64($l11 + 192, 0);
namespace\__storeF64($l11 + 184, $l5);
namespace\__storeF64($l11 + 176, $l13);
namespace\__storeI64($l11 + 200, 0);
namespace\__storeI328($l11 + 208, 0);
$l13 = (namespace\__loadF64($l11 + 3152));
namespace\__storeF64($l11 + 112, $l13);
$l20 = ($l17 & 1) ? (0.6) : (0.5);
namespace\__storeF64($l11 + 152, $l13 * $l20);
$l14 = $l9 & 255;
$l16 = $l3;
$l17 = $l2;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l16 === 0))) { goto B128; }
$l18 = (namespace\__loadI328U((($l17 + 72) & 0xFFFFFFFF)));
if (((($l8 & 1) === 0))) { goto B137; }
if ((($l18 === 0))) { goto B136; }
if ((($l18 === 6))) { goto B136; }
goto B135;
B137:
if ((($l18 < $l14))) { goto B136; }
if ((($l18 !== $l14))) { goto B135; }
if ((((namespace\__loadI32((($l17 + 48) & 0xFFFFFFFF))) >= $l10))) { goto B135; }
B136:
$l19 = (namespace\__loadI64((($l17 + 16) & 0xFFFFFFFF)));
$t40 = namespace\__loadI64((($l17 + 8) & 0xFFFFFFFF));
$l18 = (int)(($l19 < -6917529027641081856));
if ((((($l18) ? (((($l19 >> 56) & 255)) & 31) : $t40) !== 11))) { goto B135; }
$t42 = namespace\__loadI32($l17);
if (((namespace\f21(($l18) ? $l17 : $t42, 1051883, 11)))) { goto B135; }
$t45 = F2006::run(($l11 + 320) & 0xFFFFFFFF, $l1, 1235592, ($l17 + 24) & 0xFFFFFFFF, ($l11 + 112) & 0xFFFFFFFF);
B135:
$l16 = (\is_int($v64 = $l16 + -1) ? $v64 : namespace\__add64($l16, -1));
$l17 = ($l17 + 80) & 0xFFFFFFFF;
continue 1;
}
B128:
namespace\__storeI64($l11 + 56, 0);
namespace\__storeF64($l11 + 40, $l12);
namespace\__storeF64($l11 + 32, $l7);
namespace\__storeF64($l11 + 24, $l6);
namespace\__storeF64($l11 + 16, $l4);
$l12 = (namespace\__loadF64($l11 + 3152));
namespace\__storeF64($l11 + 8, $l12);
namespace\__storeI64($l11 + 64, 0);
namespace\__storeI64($l11 + 88, 0);
namespace\__storeF64($l11 + 80, $l5);
namespace\__storeI64($l11 + 96, 0);
namespace\__storeI328($l11 + 104, 0);
namespace\__storeF64($l11 + 48, $l20 * $l12);
$l7 = (namespace\__loadF64($l11 + 3160));
namespace\__storeF64($l11 + 72, ((namespace\__loadI328U($l11 + 3394))) ? ($l12 * $l7) : $l7);
$l18 = $l8 & 1;
$l8 = $l9 & 255;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l3 === 0))) { goto B191; }
$l17 = (namespace\__loadI328U((($l2 + 72) & 0xFFFFFFFF)));
if ((($l18 === 0))) { goto B200; }
if ((($l17 === 0))) { goto B199; }
if ((($l17 === 6))) { goto B199; }
goto B198;
B200:
if ((($l17 < $l8))) { goto B199; }
if ((($l17 !== $l8))) { goto B198; }
if ((((namespace\__loadI32((($l2 + 48) & 0xFFFFFFFF))) >= $l10))) { goto B198; }
B199:
if (((namespace\f66($l2, 1241568)) & 1)) { goto B198; }
if (((F2490::run($l2)) & 1)) { goto B198; }
$l16 = (namespace\__loadI64((($l2 + 16) & 0xFFFFFFFF)));
$t63 = namespace\__loadI64((($l2 + 8) & 0xFFFFFFFF));
$l17 = (int)(($l16 < -6917529027641081856));
if ((((($l17) ? (((($l16 >> 56) & 255)) & 31) : $t63) !== 11))) { goto B223; }
$t65 = namespace\__loadI32($l2);
if ((((namespace\f21(($l17) ? $l2 : $t65, 1051883, 11)) === 0))) { goto B198; }
B223:
$t68 = F2006::run(($l11 + 320) & 0xFFFFFFFF, $l1, $l2, ($l2 + 24) & 0xFFFFFFFF, ($l11 + 8) & 0xFFFFFFFF);
B198:
$l3 = (\is_int($v64 = $l3 + -1) ? $v64 : namespace\__add64($l3, -1));
$l2 = ($l2 + 80) & 0xFFFFFFFF;
continue 1;
}
B191:
F1992::run(($l11 + 320) & 0xFFFFFFFF);
namespace\__copy($__bloodpdfEngineM, $l0, ($l11 + 320) & 0xFFFFFFFF, 3152);
$__bloodpdfEngineG0 = ($l11 + 3472) & 0xFFFFFFFF;
return;
B40:
$l18 = (namespace\__loadI328U((($l17 + 72) & 0xFFFFFFFF)));
if ((($l14 === 0))) { goto B251; }
if ((($l18 === 0))) { goto B250; }
if ((($l18 === 6))) { goto B250; }
goto B249;
B251:
if ((($l18 < $l15))) { goto B250; }
if ((($l18 !== $l15))) { goto B249; }
if ((((namespace\__loadI32((($l17 + 48) & 0xFFFFFFFF))) >= $l10))) { goto B249; }
B250:
$l19 = (namespace\__loadI64((($l17 + 16) & 0xFFFFFFFF)));
$t78 = namespace\__loadI64((($l17 + 8) & 0xFFFFFFFF));
$l18 = (int)(($l19 < -6917529027641081856));
if ((((($l18) ? (((($l19 >> 56) & 255)) & 31) : $t78) !== 12))) { goto B249; }
$t80 = namespace\__loadI32($l17);
if (((namespace\f21(($l18) ? $l17 : $t80, 1058681, 12)))) { goto B249; }
$t83 = F2006::run(($l11 + 320) & 0xFFFFFFFF, $l1, $l17, ($l17 + 24) & 0xFFFFFFFF, ($l11 + 216) & 0xFFFFFFFF);
B249:
$l16 = (\is_int($v64 = $l16 + -1) ? $v64 : namespace\__add64($l16, -1));
$l17 = ($l17 + 80) & 0xFFFFFFFF;
continue 1;
}
}
}
