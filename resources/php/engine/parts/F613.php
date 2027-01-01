<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F613 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8) {
global $__bloodpdfEngineG0;
$l11 = 0;
$l12 = 0.0;
$l13 = 0.0;
$l14 = 0.0;
$l15 = 0;
$l16 = 0;
$l17 = 0.0;
$l18 = 0;
$l19 = 0;
$l20 = 0;
$l9 = ($__bloodpdfEngineG0 - 352) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l9;
$t0 = namespace\__loadI64($l0 + 1568);
$l10 = (namespace\__loadI32($l1 + 84));
if ((!(($l10 ^ \PHP_INT_MIN) < ($t0 ^ \PHP_INT_MIN)))) { goto B20; }
$t3 = namespace\__loadI64($l0 + 2280);
$l11 = (namespace\__loadI32($l1 + 88));
if ((!(($l11 ^ \PHP_INT_MIN) < ($t3 ^ \PHP_INT_MIN)))) { goto B19; }
$l11 = ((namespace\__loadI32($l0 + 2272)) + ((($l11 * 96) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l12 = (namespace\__loadF64($l11 + 80));
$l13 = (namespace\__loadF64($l11 + 48));
$l14 = 0.0;
$l15 = ((namespace\__loadI32($l0 + 1560)) + ((($l10 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l10 = (namespace\__loadI328U((($l15 + 3085) & 0xFFFFFFFF))) & 1;
if ((($l10 === 0))) { goto B38; }
$t12 = namespace\__loadF64($l11 + 64);
$t13 = namespace\__loadF64($l11 + 32);
$l14 = $t12 + $t13;
B38:
$l12 = ($l10) ? ($l13 + $l12) : (0.0);
$l5 = ($l5 - $l4) + (($l8 & 1) ? (0.0) : $l12);
if (((((int)(($l5 > (0.0)))) === 0))) { goto B15; }
$t15 = namespace\__loadI64($l0 + 2648);
$l16 = $l3;
if ((!(($l16 ^ \PHP_INT_MIN) < ($t15 ^ \PHP_INT_MIN)))) { goto B18; }
$l11 = ((namespace\__loadI32($l0 + 2640)) + ((($l3 * 920) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l13 = (namespace\__loadF64($l11 + 816));
$l17 = (namespace\__loadF64($l11 + 808));
$l10 = ($l0 + 2144) & 0xFFFFFFFF;
$t20 = namespace\__loadI32($l0 + 2616);
$l18 = (namespace\__loadI64($l0 + 2624));
F410::run(($l9 + 320) & 0xFFFFFFFF, $l1, $l10, (($l18 === 0)) ? 1298688 : $t20, $l18);
namespace\__storeF64($l9 + 304, (namespace\__loadF64($l1 + 16)));
$l2 = $l2 + $l17;
$t23 = namespace\__loadF64($l1);
namespace\__storeF64($l9 + 288, $l2 + $t23);
$l4 = $l4 + $l13;
namespace\__storeF64($l9 + 296, $l4);
$l13 = $l14 + $l4;
$t24 = namespace\__loadF64($l9 + 320);
$l2 = $l2 + $t24;
namespace\__storeF64($l9 + 312, $l5);
$l4 = 0.0;
$l14 = ($l5 - $l14) - $l12;
if (((((int)(($l14 >= (0.0)))) === 0))) { goto B80; }
$l4 = $l14;
if ((($l14 != (0.0)))) { goto B80; }
$l4 = 0.0;
B80:
$l19 = ($l0 + 1304) & 0xFFFFFFFF;
$l20 = ($l0 + 2616) & 0xFFFFFFFF;
namespace\__storeF64($l9 + 280, $l4);
namespace\__storeF64($l9 + 272, (namespace\__loadF64($l9 + 336)));
namespace\__storeF64($l9 + 264, $l13);
namespace\__storeF64($l9 + 256, $l2);
if ((((namespace\__loadI328U((($l15 + 3038) & 0xFFFFFFFF))) !== 1))) { goto B16; }
$t30 = namespace\__loadI64((($l11 + 600) & 0xFFFFFFFF));
if ((!(($l6 ^ \PHP_INT_MIN) < ($t30 ^ \PHP_INT_MIN)))) { goto B16; }
F611::run(($l9 + 232) & 0xFFFFFFFF, $l0, $l3, $l6);
F596::run(($l9 + 128) & 0xFFFFFFFF, $l1, ($l9 + 288) & 0xFFFFFFFF, ($l9 + 256) & 0xFFFFFFFF, $l7, $l8, ($l9 + 232) & 0xFFFFFFFF, $l19, $l10, $l20);
$l6 = (namespace\__loadI64($l0 + 2648));
if ((!(($l16 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN)))) { goto B17; }
$l1 = (namespace\__loadI32($l0 + 2640));
if ((((namespace\__loadI64($l0 + 2656)) !== 0))) { goto B110; }
namespace\__store24($l9 + 320, 0, $l6, $l1);
F559::run(($l9 + 320) & 0xFFFFFFFF, $l6, $l6, 1654303175);
$l1 = (namespace\__loadI32($l9 + 320));
$l6 = (namespace\__loadI64($l9 + 328));
namespace\__store24($l0 + 2640, (namespace\__loadI64($l9 + 336)), $l6, $l1);
B110:
namespace\f406(((($l1 + ((($l3 * 920) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 592) & 0xFFFFFFFF, ($l9 + 128) & 0xFFFFFFFF);
goto B15;
B20:
namespace\f48(827151587, 1);
namespace\__trap();
B19:
namespace\f48(827151587, 10);
namespace\__trap();
B18:
namespace\f48(827151587, 63);
namespace\__trap();
B17:
namespace\f48(827151587, 163);
namespace\__trap();
B16:
namespace\__zero24($l9 + 104);
F596::run($l9, $l1, ($l9 + 288) & 0xFFFFFFFF, ($l9 + 256) & 0xFFFFFFFF, $l7, $l8, ($l9 + 104) & 0xFFFFFFFF, $l19, $l10, $l20);
namespace\__storeI328($l9 + 103, (namespace\__loadI328U($l9 + 103)) & 191);
$l18 = (namespace\__loadI64($l0 + 2648));
if ((!(($l16 ^ \PHP_INT_MIN) < ($l18 ^ \PHP_INT_MIN)))) { goto B14; }
$l1 = (namespace\__loadI32($l0 + 2640));
if ((((namespace\__loadI64($l0 + 2656)) !== 0))) { goto B156; }
namespace\__store24($l9 + 320, 0, $l18, $l1);
F559::run(($l9 + 320) & 0xFFFFFFFF, $l18, $l18, 1654303175);
$l1 = (namespace\__loadI32($l9 + 320));
$l16 = (namespace\__loadI64($l9 + 328));
namespace\__store24($l0 + 2640, (namespace\__loadI64($l9 + 336)), $l16, $l1);
B156:
F762::run(((($l1 + ((($l3 * 920) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 592) & 0xFFFFFFFF, $l6, $l9);
B15:
$__bloodpdfEngineG0 = ($l9 + 352) & 0xFFFFFFFF;
return;
B14:
namespace\f48(827151587, 195);
namespace\__trap();
}
}
