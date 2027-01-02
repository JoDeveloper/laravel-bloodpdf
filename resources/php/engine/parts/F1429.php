<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1429 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9) {
global $__bloodpdfEngineTicks;
$l10 = 0;
$l14 = 0;
$l15 = 0.0;
$l16 = 0.0;
$l17 = 0.0;
$l10 = 0;
$l11 = 4000000000;
$l12 = 0;
$l13 = $l6 & 255;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l6 = ($l1 + (((($l12 & 0xFFFFFFFF)) << (6 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l2 === $l12))) { goto B14; }
if ((!(($l4 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN)))) { goto B22; }
if (((F1427::run($l3, $l4, $l5, $l6)) & 1)) { goto B21; }
goto B20;
B22:
$t4 = $l13;
if ($t4 === 0) { goto B21; } elseif ($t4 === 1) { goto B30; } elseif ($t4 === 2) { goto B32; } elseif ($t4 === 3) { goto B31; } else { goto B21; }
B32:
if (((namespace\__loadI328U((($l6 + 62) & 0xFFFFFFFF))))) { goto B21; }
goto B20;
B31:
if (((namespace\__loadI328U((($l6 + 61) & 0xFFFFFFFF))))) { goto B20; }
if ((((namespace\__loadI328U((($l6 + 62) & 0xFFFFFFFF))) === 0))) { goto B21; }
goto B20;
B30:
if ((((namespace\__loadI328U((($l6 + 61) & 0xFFFFFFFF))) === 0))) { goto B20; }
B21:
$t13 = namespace\__loadI3216U((($l6 + 56) & 0xFFFFFFFF));
$t14 = namespace\__loadI3216U((($l6 + 58) & 0xFFFFFFFF));
$t15 = namespace\__loadI328U((($l6 + 60) & 0xFFFFFFFF));
$t16 = namespace\__loadF64((($l6 + 24) & 0xFFFFFFFF));
$l14 = (F1430::run($l7, $l8, $l9, $t13, $t14, $t15, $t16));
if ((($l14 < $l11))) { goto B19; }
B20:
$l12 = (\is_int($v64 = $l12 + 1) ? $v64 : namespace\__add64($l12, 1));
$l6 = ($l6 + 64) & 0xFFFFFFFF;
continue 1;
B19:
break;
}
$l12 = (\is_int($v64 = $l12 + 1) ? $v64 : namespace\__add64($l12, 1));
$l15 = (namespace\__loadF64($l6 + 48));
$l16 = (namespace\__loadF64($l6 + 40));
$l17 = (namespace\__loadF64($l6 + 32));
$l10 = 1;
$l11 = $l14;
continue 1;
B14:
break;
}
namespace\__storeF64($l0 + 24, $l15);
namespace\__storeF64($l0 + 16, $l16);
namespace\__storeF64($l0 + 8, $l17);
namespace\__storeI328($l0, $l10);
}
}
