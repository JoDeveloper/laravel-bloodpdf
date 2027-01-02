<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F545 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l8 = 0;
$l9 = 0;
$l10 = 0.0;
$l11 = 0.0;
$l12 = 0.0;
$l13 = 0;
$l14 = 0.0;
$l15 = 0.0;
$l16 = 0.0;
$l17 = 0;
$l18 = 0;
$l19 = 0.0;
$l6 = ($__bloodpdfEngineG0 - 352) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l6;
$l7 = ($l1 + 2496) & 0xFFFFFFFF;
F286::run(($l6 + 16) & 0xFFFFFFFF, $l7, $l3);
$l8 = 0;
$l9 = (namespace\__loadI64($l6 + 16));
if (((($l9 & 255) === 1))) { goto B23; }
$l10 = 0.0;
$l7 = 0;
$l11 = $l4;
$l4 = 0.0;
$l12 = 0.0;
goto B22;
B23:
$l9 = (($l9 >> 32) & 4294967295);
$l13 = ($l9 & 0xFFFFFFFF);
if (((F536::run($l7, $l13, 1248968)) & 1)) { goto B35; }
$l12 = 0.0;
$l7 = 0;
$l10 = 0.0;
$l11 = $l4;
$l4 = 0.0;
goto B22;
B35:
$l7 = 0;
$t4 = namespace\__loadI64($l1 + 2432);
if ((!(($l9 ^ \PHP_INT_MIN) < ($t4 ^ \PHP_INT_MIN)))) { goto B49; }
$l7 = (namespace\__loadI32((((namespace\__loadI32($l1 + 2424)) + (($l13 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)));
B49:
$t8 = namespace\__loadI64($l1 + 736);
if ((!(($l7 ^ \PHP_INT_MIN) < ($t8 ^ \PHP_INT_MIN)))) { goto B21; }
$l13 = ((namespace\__loadI32($l1 + 728)) + ((($l7 * 3152) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l7 = (namespace\__loadI328U($l13 + 3128));
F561::run(($l6 + 320) & 0xFFFFFFFF, $l13, $l4);
F138::run(($l6 + 288) & 0xFFFFFFFF, $l13, $l4);
F139::run(($l6 + 256) & 0xFFFFFFFF, $l13);
namespace\f562($l6, ($l13 + 1472) & 0xFFFFFFFF, $l4);
$l10 = (namespace\__loadF64($l6 + 312));
$l11 = (namespace\__loadF64($l6 + 296));
$l14 = (namespace\__loadF64($l6 + 280));
$l12 = (namespace\__loadF64($l6 + 264));
$l15 = (($l10 + $l11) + $l14) + $l12;
if ((((namespace\__loadI64($l6)) !== 1))) { goto B78; }
$t18 = namespace\__loadI328U((($l13 + 3061) & 0xFFFFFFFF));
$t19 = namespace\__loadI64($l6 + 8);
$l16 = (F563::run($t18, \unpack('e', \pack('q', $t19))[1], $l11, $l10, $l12, $l14));
$l17 = (namespace\__loadI328U((($l13 + 1656) & 0xFFFFFFFF)));
$l18 = (namespace\__loadI328U((($l13 + 1704) & 0xFFFFFFFF)));
goto B77;
B78:
$l16 = 0.0;
$t23 = namespace\__loadF64($l6 + 344);
$l18 = (namespace\__loadI328U((($l13 + 1704) & 0xFFFFFFFF)));
$t25 = namespace\__loadF64($l6 + 328);
$l17 = (namespace\__loadI328U((($l13 + 1656) & 0xFFFFFFFF)));
$l19 = (($l4 - (($l18) ? $t23 : (0.0))) - (($l17) ? $t25 : (0.0))) - $l15;
if (((((int)(($l19 >= (0.0)))) === 0))) { goto B77; }
$l16 = 0.0;
if ((($l19 == (0.0)))) { goto B77; }
$l16 = $l19;
B77:
$l11 = (F564::run($l13, $l16, $l4, $l11, $l10, $l12, $l14));
F565::run((int)((($l18 & 255) === 0)), (int)((($l17 & 255) === 0)), $l4, $l15 + $l11, ($l6 + 320) & 0xFFFFFFFF);
$t30 = namespace\__loadF64($l6 + 328);
$t31 = namespace\__loadF64($l6 + 264);
$t32 = namespace\__loadF64($l6 + 296);
$l12 = ($t30 + $t31) + $t32;
$t33 = namespace\__loadF64($l6 + 320);
$t34 = namespace\__loadF64($l6 + 256);
$t35 = namespace\__loadF64($l6 + 288);
$l4 = ($t33 + $t34) + $t35;
$l10 = ((namespace\__loadF64($l6 + 344)) + $l14) + $l10;
B22:
$t37 = namespace\__loadI64($l1 + 2432);
if ((!(($l3 ^ \PHP_INT_MIN) < ($t37 ^ \PHP_INT_MIN)))) { goto B121; }
$l8 = (namespace\__loadI32((((namespace\__loadI32($l1 + 2424)) + (($l3 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)));
B121:
$t41 = namespace\__loadI64($l1 + 736);
if ((!(($l8 ^ \PHP_INT_MIN) < ($t41 ^ \PHP_INT_MIN)))) { goto B20; }
if (((((namespace\__loadI328U((((namespace\__loadI32($l1 + 728)) + ((($l8 * 3152) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 3059)) & 30) !== 4))) { goto B133; }
namespace\__storeI64($l6 + 136, 0);
namespace\__storeI64($l6 + 128, 0);
F566::run(($l6 + 144) & 0xFFFFFFFF, $l1, $l2, $l3, $l11, $l5, 1245920, 0, 0.0, ($l6 + 128) & 0xFFFFFFFF);
goto B132;
B133:
F567::run(($l6 + 144) & 0xFFFFFFFF, $l1, $l2, $l3, $l11, $l5, 1245920, 0, 0.0);
B132:
if ((($l4 != (0.0)))) { goto B146; }
if ((($l10 != (0.0)))) { goto B146; }
if (((($l7 | ((int)(($l12 != (0.0))))) === 0))) { goto B145; }
B146:
$t49 = namespace\__loadI64($l1 + 3160);
$l3 = (namespace\__loadI32($l6 + 232));
if ((!(($l3 ^ \PHP_INT_MIN) < ($t49 ^ \PHP_INT_MIN)))) { goto B19; }
$l8 = ($l6 + 64) & 0xFFFFFFFF;
$l3 = ((namespace\__loadI32($l1 + 3152)) + ((($l3 * 96) & 0xFFFFFFFF))) & 0xFFFFFFFF;
namespace\__storeI64($l8, (namespace\__loadI64($l3 + 32)));
namespace\__storeI64($l8 + 8, (namespace\__loadI64($l3 + 40)));
namespace\__storeI64($l8 + 16, (namespace\__loadI64($l3 + 48)));
namespace\__storeI64($l8 + 24, (namespace\__loadI64($l3 + 56)));
$l8 = ($l6 + 96) & 0xFFFFFFFF;
namespace\__storeI64($l8, (namespace\__loadI64($l3 + 64)));
namespace\__storeI64($l8 + 8, (namespace\__loadI64($l3 + 72)));
namespace\__storeI64($l8 + 16, (namespace\__loadI64($l3 + 80)));
namespace\__storeI64($l8 + 24, (namespace\__loadI64($l3 + 88)));
$l5 = (namespace\__loadF64($l3 + 24));
$l14 = (namespace\__loadF64($l3 + 16));
$l15 = (namespace\__loadF64($l3));
$l16 = (namespace\__loadF64($l6 + 160));
$l19 = (namespace\__loadF64($l3 + 8));
namespace\__storeF64($l6 + 40, $l12 + $l19);
namespace\__storeF64($l6 + 32, $l4 + $l15);
namespace\__storeF64($l6 + 48, $l14);
namespace\__storeF64($l6 + 56, $l10 + (($l7) ? (($l11 - $l19) - $l16) : $l5));
namespace\__storeI32($l6 + 232, (F140::run(($l1 + 3024) & 0xFFFFFFFF, ($l6 + 32) & 0xFFFFFFFF)));
B145:
namespace\__copy($__bloodpdfEngineM, $l0, ($l6 + 144) & 0xFFFFFFFF, 112);
$__bloodpdfEngineG0 = ($l6 + 352) & 0xFFFFFFFF;
return;
B21:
namespace\f48(1884259865, 24);
namespace\__trap();
B20:
namespace\f48(1884259865, 167);
namespace\__trap();
B19:
namespace\f48(1884259865, 217);
namespace\__trap();
}
}
