<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2592 {
public static function run($l0, $l1, $l2, $l3, $l4) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineG0;
$l6 = 0;
$l7 = 0;
$l8 = 0.0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0.0;
$l13 = 0.0;
$l14 = 0;
$l15 = 0.0;
$l16 = 0.0;
$l17 = 0.0;
$l18 = 0.0;
$l19 = 0.0;
$l20 = 0;
$l21 = 0;
$l5 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l5;
if ((($l4 > 15))) { goto B21; }
$l6 = (namespace\__loadI64($l2 + 40));
if ((($l6 === 0))) { goto B21; }
$t3 = namespace\__loadI64($l0 + 736);
$l7 = (namespace\__loadI32($l2 + 84));
if ((!(($l7 ^ \PHP_INT_MIN) < ($t3 ^ \PHP_INT_MIN)))) { goto B21; }
if (((((namespace\__loadI328U((((namespace\__loadI32($l0 + 728)) + ((($l7 * 3152) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 3059)) & 28) === 4))) { goto B21; }
$t9 = namespace\__loadI64($l0 + 3160);
$l7 = (namespace\__loadI32($l2 + 88));
if ((!(($l7 ^ \PHP_INT_MIN) < ($t9 ^ \PHP_INT_MIN)))) { goto B37; }
$l7 = ((namespace\__loadI32($l0 + 3152)) + ((($l7 * 96) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t13 = namespace\__loadF64($l7 + 64);
$t14 = namespace\__loadF64($l7 + 80);
$t15 = namespace\__loadF64($l7 + 32);
$t16 = namespace\__loadF64($l7 + 48);
$l8 = ((($l3 - $t13) - $t14) - $t15) - $t16;
if (((((int)(($l8 > (0.0)))) === 0))) { goto B21; }
$l9 = (namespace\__loadI32($l2 + 32));
if ((((namespace\__loadI64($l2 + 48)) !== 0))) { goto B54; }
namespace\__store24($l5 + 8, 0, $l6, $l9);
namespace\f528(($l5 + 8) & 0xFFFFFFFF, $l6, $l6, 2110436227);
$l9 = (namespace\__loadI32($l5 + 8));
$l10 = (namespace\__loadI64($l5 + 16));
namespace\__store24($l2 + 32, (namespace\__loadI64($l5 + 24)), $l10, $l9);
B54:
$l11 = ($l4 + 1) & 0xFFFFFFFF;
$l10 = 0;
$l12 = 0.0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l4 = ($l9 + (namespace\__mul32((($l10 & 0xFFFFFFFF)), 112))) & 0xFFFFFFFF;
$l13 = \abs($l12);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l6 === $l10))) { goto B84; }
$t25 = namespace\__loadI64($l0 + 736);
$l7 = (namespace\__loadI32((($l4 + 84) & 0xFFFFFFFF)));
if ((!(($l7 ^ \PHP_INT_MIN) < ($t25 ^ \PHP_INT_MIN)))) { goto B90; }
$l7 = ((namespace\__loadI32($l0 + 728)) + ((($l7 * 3152) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if (((((namespace\__loadI328U($l7 + 3060)) & 6) === 2))) { goto B90; }
if (((namespace\__loadI328U($l7 + 3111)))) { goto B90; }
if (((((int)(($l13 > (0.001)))) === 0))) { goto B104; }
F580::run($l0, $l4, 0.0, $l12);
B104:
$l14 = (namespace\__loadI328U((($l7 + 1512) & 0xFFFFFFFF)));
if ((($l14 === 2))) { goto B109; }
if ((($l14 !== 3))) { goto B90; }
if ((((namespace\__loadF64((($l7 + 1504) & 0xFFFFFFFF))) == (0.0)))) { goto B90; }
B109:
$t39 = namespace\__loadI64($l0 + 3160);
$l14 = (namespace\__loadI32((($l4 + 88) & 0xFFFFFFFF)));
if ((!(($l14 ^ \PHP_INT_MIN) < ($t39 ^ \PHP_INT_MIN)))) { goto B83; }
$l14 = ((namespace\__loadI32($l0 + 3152)) + ((($l14 * 96) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l15 = (namespace\__loadF64($l14 + 32));
$l16 = (namespace\__loadF64($l14 + 48));
$l17 = (namespace\__loadF64($l14 + 64));
$l18 = (namespace\__loadF64($l14 + 80));
$l19 = (($l15 + $l16) + $l17) + $l18;
$t47 = namespace\__loadI328U((($l7 + 3061) & 0xFFFFFFFF));
$t48 = namespace\f245(($l7 + 1496) & 0xFFFFFFFF, $l8);
$t49 = F1254::run($t47, $t48, $l15, $l16, $l17, $l18);
$t50 = F1161::run($l7, $t49, $l8, $l15, $l16, $l17, $l18);
$l15 = $l19 + $t50;
$l16 = (namespace\__loadF64((($l4 + 24) & 0xFFFFFFFF)));
if (((((int)(($l15 > ($l16 + (0.01))))) === 0))) { goto B125; }
F1594::run($l0, $l1, $l4, $l15);
goto B80;
B125:
if (((((int)(($l15 < ($l16 + (-0.01))))) === 0))) { goto B90; }
if (((namespace\__loadI328U($l7 + 3062)))) { goto B89; }
B90:
$l10 = (\is_int($v64 = $l10 + 1) ? $v64 : namespace\__add64($l10, 1));
$l4 = ($l4 + 112) & 0xFFFFFFFF;
continue 1;
B89:
break;
}
namespace\__storeF64($l4 + 24, $l15);
$l7 = (namespace\__loadI32($l4 + 92));
if ((($l7 === 4294967295))) { goto B80; }
$l20 = (namespace\__loadI64($l0 + 4360));
if ((!(($l7 ^ \PHP_INT_MIN) < ($l20 ^ \PHP_INT_MIN)))) { goto B80; }
$l14 = (namespace\__loadI32($l0 + 4352));
$l21 = (($l7 * 696) & 0xFFFFFFFF);
$l7 = ($l14 + $l21) & 0xFFFFFFFF;
if ((((namespace\__loadI328U($l7 + 112)) !== 1))) { goto B80; }
$l17 = $l15 - $l19;
if (((((int)(($l17 >= (0.0)))) === 0))) { goto B178; }
if ((($l17 != (0.0)))) { goto B177; }
B178:
$l17 = 0.0;
B177:
$l19 = (namespace\__loadF64($l7 + 136));
$l13 = (namespace\__loadF64($l7 + 128));
$l18 = (namespace\__loadF64($l7 + 120));
if ((((namespace\__loadI64($l0 + 4368)) === 0))) { goto B82; }
goto B81;
B84:
if (((((int)(($l12 > (0.0)))) === 0))) { goto B21; }
$l16 = (namespace\__loadF64($l2 + 24));
$l15 = $l12 + $l16;
if ((($l3 < $l15))) { goto B200; }
if ((($l15 != $l15))) { goto B200; }
if ((($l3 == $l15))) { goto B208; }
$l3 = $l15;
goto B200;
B208:
$l3 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l15))[1]) | (\unpack('q', \pack('e', $l3))[1]))))[1];
B200:
if (((((int)(($l3 > $l16))) === 0))) { goto B21; }
namespace\__storeF64($l2 + 24, $l3);
F999::run($l0, $l1, $l2);
goto B21;
B83:
namespace\f48(1055218113, 160);
namespace\__trap();
B82:
namespace\__store24($l5 + 8, 0, $l20, $l14);
namespace\f144(($l5 + 8) & 0xFFFFFFFF, $l20, $l20, 2110436227);
$l14 = (namespace\__loadI32($l5 + 8));
$l20 = (namespace\__loadI64($l5 + 16));
namespace\__store24($l0 + 4352, (namespace\__loadI64($l5 + 24)), $l20, $l14);
B81:
$l7 = ($l14 + $l21) & 0xFFFFFFFF;
namespace\__storeF64($l7 + 144, $l17);
namespace\__storeF64($l7 + 136, $l19);
namespace\__storeF64($l7 + 128, $l13);
namespace\__storeF64($l7 + 120, $l18);
namespace\__storeI328($l7 + 112, 1);
B80:
$l10 = (\is_int($v64 = $l10 + 1) ? $v64 : namespace\__add64($l10, 1));
F2592::run($l0, $l1, $l4, $l15, $l11);
$l12 = $l12 + ($l15 - $l16);
continue 1;
}
B37:
namespace\f48(1055218113, 60);
namespace\__trap();
B21:
$__bloodpdfEngineG0 = ($l5 + 32) & 0xFFFFFFFF;
}
}
