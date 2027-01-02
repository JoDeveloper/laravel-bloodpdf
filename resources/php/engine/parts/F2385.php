<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2385 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l4 = 0;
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
$l16 = 0;
$l17 = 0;
$l18 = 0;
$l19 = 0;
$l20 = 0;
$l21 = 0.0;
$l22 = 0.0;
$l3 = ($__bloodpdfEngineG0 - 240) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
namespace\f968(($l3 + 32) & 0xFFFFFFFF, $l1);
$l4 = (namespace\__loadI64($l3 + 48));
$l5 = (namespace\__loadI32($l3 + 32));
$l6 = (namespace\__loadI64($l3 + 40));
if ((((2 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN)))) { goto B30; }
namespace\f315($l5, $l6, $l4);
F1104::run(($l3 + 192) & 0xFFFFFFFF, $l1, $l2, 0.0);
$l7 = (namespace\__loadI64($l3 + 208));
namespace\__storeI64($l3 + 184, $l7);
$l8 = (namespace\__loadI64($l3 + 200));
namespace\__storeI64($l3 + 176, $l8);
$l9 = (namespace\__loadI64($l3 + 192));
namespace\__storeI64($l3 + 168, $l9);
$l6 = (namespace\__loadI64($l3 + 216));
namespace\__storeI64($l3 + 144, $l6);
$l10 = (namespace\__loadI64($l3 + 224));
namespace\__storeI64($l3 + 152, $l10);
$l11 = (namespace\__loadI64($l3 + 232));
namespace\__storeI64($l3 + 160, $l11);
namespace\__storeI64($l0 + 16, $l7);
namespace\__storeI64($l0 + 8, $l8);
namespace\__storeI64($l0, $l9);
namespace\__storeI64($l0 + 24, $l6);
namespace\__storeI64($l0 + 32, $l10);
namespace\__storeI64($l0 + 40, $l11);
goto B29;
B30:
namespace\__storeI64($l3 + 96, 0);
namespace\__storeI328($l3 + 112, 2);
namespace\__storeI64($l3 + 104, 0);
namespace\__storeI328($l3 + 136, 2);
namespace\__storeI64($l3 + 120, 0);
namespace\__storeI64($l3 + 128, 0);
$l12 = ($l5 + 24) & 0xFFFFFFFF;
$l13 = ($l3 + 217) & 0xFFFFFFFF;
$l14 = ($l5 + 40) & 0xFFFFFFFF;
$l15 = ($l5 + 32) & 0xFFFFFFFF;
$l7 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((!(($l7 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN)))) { goto B86; }
$l1 = 24;
F284::run(($l3 + 8) & 0xFFFFFFFF, ($l5 + (namespace\__mul32((($l7 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF);
$l8 = (namespace\__loadI64($l3 + 24));
namespace\__storeI64($l3 + 88, $l8);
$l10 = (namespace\__loadI64($l3 + 16));
namespace\__storeI64($l3 + 80, $l10);
namespace\__storeI32($l3 + 76, (namespace\__loadI32($l3 + 12)));
$l16 = (namespace\__loadI32($l3 + 8));
namespace\__storeI32($l3 + 72, $l16);
$l9 = (\is_int($v64 = $l7 + 1) ? $v64 : namespace\__add64($l7, 1));
$l17 = 0;
$l18 = (int)(($l8 < -6917529027641081856));
$l10 = ($l18) ? (((($l8 >> 56) & 255)) & 31) : $l10;
$l11 = (\is_int($v64 = $l10 + -4) ? $v64 : namespace\__add64($l10, -4));
if ((((2 ^ \PHP_INT_MIN) < ($l11 ^ \PHP_INT_MIN)))) { goto B83; }
$t16 = ($l11 & 0xFFFFFFFF);
if ($t16 === 0) { goto B109; } elseif ($t16 === 1) { goto B85; } elseif ($t16 === 2) { goto B84; } else { goto B109; }
B109:
if (((namespace\f21(($l18) ? (($l3 + 72) & 0xFFFFFFFF) : $l16, 1051993, 4)))) { goto B83; }
$l1 = 0;
$l17 = 0;
goto B83;
B86:
namespace\f315($l5, $l6, $l4);
namespace\__copy($__bloodpdfEngineM, $l0, ($l3 + 96) & 0xFFFFFFFF, 48);
goto B29;
B85:
if (((namespace\f21(($l18) ? (($l3 + 72) & 0xFFFFFFFF) : $l16, 1051824, 5)))) { goto B83; }
$l17 = 1;
$l1 = 0;
goto B83;
B84:
$l1 = 24;
$l19 = ($l18) ? (($l3 + 72) & 0xFFFFFFFF) : $l16;
$l20 = (namespace\f21($l19, 1053886, 6));
if ((($l7 !== 0))) { goto B135; }
if (($l20)) { goto B135; }
$l11 = (namespace\__loadI64($l14));
$t25 = namespace\__loadI64($l15);
$l20 = (int)(($l11 < -6917529027641081856));
$l11 = namespace\__add64((($l20) ? (((($l11 >> 56) & 255)) & 31) : $t25), -3);
if ((((3 ^ \PHP_INT_MIN) < ($l11 ^ \PHP_INT_MIN)))) { goto B135; }
$t27 = ($l11 & 0xFFFFFFFF);
if ($t27 === 0) { goto B149; } elseif ($t27 === 1) { goto B135; } elseif ($t27 === 2) { goto B135; } elseif ($t27 === 3) { goto B148; } else { goto B149; }
B149:
$t28 = namespace\__loadI32($l12);
if (((namespace\f21(($l20) ? $l12 : $t28, 1054498, 3)))) { goto B135; }
goto B147;
B148:
$t31 = namespace\__loadI32($l12);
if (((namespace\f21(($l20) ? $l12 : $t31, 1055486, 6)))) { goto B135; }
B147:
$l1 = 0;
B135:
$l17 = (int)(((namespace\f21($l19, 1055486, 6)) === 0));
if (((($l9 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN)))) { goto B82; }
goto B80;
B83:
if ((!(($l9 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN)))) { goto B79; }
if ((($l10 !== 6))) { goto B81; }
B82:
$l19 = ($l18) ? (($l3 + 72) & 0xFFFFFFFF) : $l16;
if ((((namespace\f21($l19, 1053886, 6)) === 0))) { goto B80; }
B81:
F927::run(($l3 + 192) & 0xFFFFFFFF, ($l5 + (namespace\__mul32((($l9 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF, $l2);
if ((((namespace\__loadI328U($l3 + 192)) !== 1))) { goto B79; }
namespace\__storeI32($l3 + 64, (namespace\__loadI32($l13)));
namespace\__storeI32($l3 + 67, (namespace\__loadI32($l13 + 3)));
$l9 = (\is_int($v64 = $l7 + 2) ? $v64 : namespace\__add64($l7, 2));
$l20 = (namespace\__loadI328U($l3 + 216));
$l21 = (namespace\__loadF64($l3 + 208));
$l22 = (namespace\__loadF64($l3 + 200));
goto B78;
B80:
$l21 = 0.0;
$l20 = 1;
$l22 = 0.0;
goto B77;
B79:
$l21 = 0.0;
$l20 = 1;
$l22 = 0.0;
B78:
$l19 = 0;
if ((($l10 === 6))) { goto B209; }
$l7 = $l9;
goto B76;
B209:
$l19 = ($l18) ? (($l3 + 72) & 0xFFFFFFFF) : $l16;
B77:
$l7 = $l9;
$l19 = (int)(((namespace\f21($l19, 1053886, 6)) === 0));
B76:
if ((($l8 < 1))) { goto B221; }
namespace\f64(($l3 + 72) & 0xFFFFFFFF);
B221:
if ((($l19 === 0))) { goto B227; }
$l22 = 0.0;
$l21 = 50.0;
$l20 = 2;
goto B226;
B227:
if ((($l17 === 0))) { goto B235; }
$l21 = (100.0) - $l21;
$l22 = -$l22;
$l20 = 3;
goto B226;
B235:
namespace\__storeI32($l3 + 59, (namespace\__loadI32($l3 + 67)));
namespace\__storeI32($l3 + 56, (namespace\__loadI32($l3 + 64)));
B226:
$l1 = ((($l3 + 96) & 0xFFFFFFFF) + $l1) & 0xFFFFFFFF;
namespace\__storeI328($l1 + 16, $l20);
namespace\__storeF64($l1 + 8, $l21);
namespace\__storeF64($l1, $l22);
namespace\__storeI32($l1 + 17, (namespace\__loadI32($l3 + 56)));
namespace\__storeI32($l1 + 20, (namespace\__loadI32($l3 + 59)));
continue 1;
}
B29:
$__bloodpdfEngineG0 = ($l3 + 240) & 0xFFFFFFFF;
}
}
