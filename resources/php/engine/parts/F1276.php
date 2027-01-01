<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1276 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineG0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l13 = 0;
$l14 = 0;
$l15 = 0;
$l16 = 0.0;
$l17 = 0.0;
$l18 = 0.0;
$l7 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l7;
if ((((namespace\__loadI328U($l0 + 102)) !== 1))) { goto B16; }
$l8 = (namespace\__loadI32($l0 + 92));
if ((($l8 === 4294967295))) { goto B16; }
$l9 = (namespace\__loadI64($l1 + 8));
if ((!(($l8 ^ \PHP_INT_MIN) < ($l9 ^ \PHP_INT_MIN)))) { goto B24; }
$l10 = (namespace\__loadI32($l1));
$l11 = (namespace\__loadI32((((($l10 + ((($l8 * 696) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 664) & 0xFFFFFFFF)));
if ((($l11 === 0))) { goto B16; }
$l12 = 0;
$l13 = 0;
$l14 = $l2;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l3 === $l12))) { goto B16; }
if ((((namespace\__loadI32($l14)) !== $l11))) { goto B42; }
if ((!(($l12 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN)))) { goto B48; }
$l15 = (namespace\__loadI64($l6 + 8));
$l16 = (namespace\__loadF64((($l4 + (($l13 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)));
$l17 = (namespace\__loadF64($l0 + 16));
if (((((int)(($l16 > ($l17 + (0.5))))) === 0))) { goto B53; }
if ((!(($l12 ^ \PHP_INT_MIN) < ($l15 ^ \PHP_INT_MIN)))) { goto B47; }
$l18 = (namespace\__loadF64((((namespace\__loadI32($l6)) + (($l13 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)));
if ((((namespace\__loadI64($l1 + 16)) !== 0))) { goto B65; }
namespace\__store24($l7 + 8, 0, $l9, $l10);
namespace\f149(($l7 + 8) & 0xFFFFFFFF, $l9, $l9, 1412761277);
$l10 = (namespace\__loadI32($l7 + 8));
$l9 = (namespace\__loadI64($l7 + 16));
namespace\__store24($l1, (namespace\__loadI64($l7 + 24)), $l9, $l10);
B65:
$l14 = ($l10 + ((($l8 * 696) & 0xFFFFFFFF))) & 0xFFFFFFFF;
namespace\__storeF64((($l14 + 600) & 0xFFFFFFFF), $l16);
namespace\__storeF64((($l14 + 592) & 0xFFFFFFFF), $l18);
B53:
if ((!(($l12 ^ \PHP_INT_MIN) < ($l15 ^ \PHP_INT_MIN)))) { goto B46; }
$l14 = ((namespace\__loadI32($l6)) + (($l13 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t27 = namespace\__loadF64($l14);
namespace\__storeF64($l14, $l17 + $t27);
goto B16;
B48:
namespace\f48(706380638, 37);
namespace\__trap();
B47:
namespace\f48(706380638, 51);
namespace\__trap();
B46:
namespace\f48(706380638, 68);
namespace\__trap();
B42:
$l14 = ($l14 + 4) & 0xFFFFFFFF;
$l13 = ($l13 + 1) & 0xFFFFFFFF;
$l12 = (\is_int($v64 = $l12 + 1) ? $v64 : namespace\__add64($l12, 1));
continue 1;
}
B24:
namespace\f48(706380638, 16);
namespace\__trap();
B16:
$l12 = (namespace\__loadI64($l0 + 40));
if (((((int)(($l12 === 0))) === 0))) { goto B115; }
$l14 = 1299072;
goto B114;
B115:
$l14 = (namespace\__loadI32($l0 + 32));
if ((((namespace\__loadI64($l0 + 48)) !== 0))) { goto B114; }
namespace\__store24($l7 + 8, 0, $l12, $l14);
namespace\f539(($l7 + 8) & 0xFFFFFFFF, $l12, $l12, 1412761277);
$l14 = (namespace\__loadI32($l7 + 8));
$l9 = (namespace\__loadI64($l7 + 16));
namespace\__store24($l0 + 32, (namespace\__loadI64($l7 + 24)), $l9, $l14);
B114:
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l12 === 0))) { goto B143; }
F1276::run($l14, $l1, $l2, $l3, $l4, $l5, $l6);
$l12 = (\is_int($v64 = $l12 + -1) ? $v64 : namespace\__add64($l12, -1));
$l14 = ($l14 + 104) & 0xFFFFFFFF;
continue 1;
}
B143:
$__bloodpdfEngineG0 = ($l7 + 32) & 0xFFFFFFFF;
}
}
