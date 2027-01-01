<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1532 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9, $l10) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineG0;
$l13 = 0;
$l14 = 0;
$l15 = 0;
$l16 = 0;
$l17 = 0;
$l11 = ($__bloodpdfEngineG0 - 112) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l11;
$l12 = 0;
namespace\__zero24($l11 + 88);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l6 === $l12))) { goto B16; }
$l13 = (\is_int($v64 = $l5 + $l12) ? $v64 : namespace\__add64($l5, $l12));
if (((($l13 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN)))) { goto B15; }
if ((!(($l13 ^ \PHP_INT_MIN) < ($l2 ^ \PHP_INT_MIN)))) { goto B24; }
if ((!(($l13 ^ \PHP_INT_MIN) < ($l4 ^ \PHP_INT_MIN)))) { goto B14; }
if (((namespace\__loadI328U((($l3 + (($l13 & 0xFFFFFFFF))) & 0xFFFFFFFF))))) { goto B24; }
F802::run(($l11 + 88) & 0xFFFFFFFF, $l13);
B24:
$l12 = (\is_int($v64 = $l12 + 1) ? $v64 : namespace\__add64($l12, 1));
continue 1;
}
B16:
namespace\__zero24($l11 + 64);
$l13 = (namespace\__loadI64($l11 + 96));
$l6 = (\is_int($v64 = $l13 + -1) ? $v64 : namespace\__add64($l13, -1));
$l9 = ($l9 - $l10) * (0.5);
$l14 = ($l11 + 49) & 0xFFFFFFFF;
$l15 = ($l11 + 24) & 0xFFFFFFFF;
$l16 = (namespace\__loadI32($l11 + 88));
$l3 = $l16;
$l12 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l13 === $l12))) { goto B54; }
$l5 = (namespace\__loadI64($l3));
if (((($l5 ^ \PHP_INT_MIN) < ($l2 ^ \PHP_INT_MIN)))) { goto B53; }
namespace\f48(1823055849, 40);
namespace\__trap();
B54:
if ((((namespace\__loadI64($l11 + 104)) === 0))) { goto B64; }
namespace\f85($l16);
B64:
namespace\__storeI64($l0 + 16, (namespace\__loadI64($l11 + 80)));
namespace\__storeI64($l0 + 8, (namespace\__loadI64($l11 + 72)));
namespace\__storeI64($l0, (namespace\__loadI64($l11 + 64)));
$__bloodpdfEngineG0 = ($l11 + 112) & 0xFFFFFFFF;
return;
B53:
$l10 = (namespace\__loadF64((($l1 + (((($l5 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)));
$l17 = (int)(($l12 === 0));
$l10 = ($l17) ? ($l10 - $l7) : $l10;
$l10 = (($l6 === $l12)) ? ($l10 - $l8) : $l10;
$l10 = ($l17) ? $l10 : ($l9 + $l10);
$l12 = (\is_int($v64 = $l12 + 1) ? $v64 : namespace\__add64($l12, 1));
$l10 = ((($l12 ^ \PHP_INT_MIN) < ($l13 ^ \PHP_INT_MIN))) ? ($l9 + $l10) : $l10;
if (((((int)(($l10 >= (0.0)))) === 0))) { goto B80; }
if ((($l10 != (0.0)))) { goto B79; }
B80:
$l10 = 0.0;
B79:
namespace\__storeI64($l15, 0);
namespace\__storeI64($l15 + 8, 0);
namespace\__storeI64($l15 + 16, 0);
namespace\__storeI32($l14, 0);
namespace\__storeI328($l14 + 4, 0);
namespace\__storeF64($l11 + 16, $l10);
namespace\__storeF64($l11 + 8, $l10);
namespace\__storeF64($l11, $l10);
namespace\__storeI328($l11 + 48, 1);
namespace\__storeI328($l11 + 56, 0);
namespace\__storeI3216($l11 + 54, 257);
$l3 = ($l3 + 8) & 0xFFFFFFFF;
F1872::run(($l11 + 64) & 0xFFFFFFFF, $l11);
$l12 = $l12;
continue 1;
}
B15:
namespace\f45(1823055849, 7);
namespace\__trap();
B14:
namespace\f48(1823055849, 17);
namespace\__trap();
}
}
