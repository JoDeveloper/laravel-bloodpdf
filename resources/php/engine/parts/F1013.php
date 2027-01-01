<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1013 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9) {
global $__bloodpdfEngineTicks;
$l10 = 0;
$l10 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l5 === $l10))) { goto B9; }
if ((($l9 === $l10))) { goto B8; }
if (((namespace\__loadI328U($l8)))) { goto B16; }
if ((!(($l10 ^ \PHP_INT_MIN) < ($l7 ^ \PHP_INT_MIN)))) { goto B7; }
if (((namespace\__loadI328U($l6)))) { goto B16; }
if ((!(($l10 ^ \PHP_INT_MIN) < ($l3 ^ \PHP_INT_MIN)))) { goto B6; }
if (((namespace\__loadI328U($l2)))) { goto B27; }
if ((!(($l10 ^ \PHP_INT_MIN) < ($l1 ^ \PHP_INT_MIN)))) { goto B5; }
$t11 = namespace\__loadF64($l0);
$t12 = namespace\__loadF64($l4);
if (((((int)(($t11 < $t12))) === 0))) { goto B16; }
B27:
if ((!(($l10 ^ \PHP_INT_MIN) < ($l1 ^ \PHP_INT_MIN)))) { goto B4; }
namespace\__storeF64($l0, (namespace\__loadF64($l4)));
namespace\__storeI328($l2, 0);
B16:
$l10 = (\is_int($v64 = $l10 + 1) ? $v64 : namespace\__add64($l10, 1));
$l8 = ($l8 + 1) & 0xFFFFFFFF;
$l6 = ($l6 + 1) & 0xFFFFFFFF;
$l2 = ($l2 + 1) & 0xFFFFFFFF;
$l4 = ($l4 + 8) & 0xFFFFFFFF;
$l0 = ($l0 + 8) & 0xFFFFFFFF;
continue 1;
}
B9:
return;
B8:
namespace\f48(2046730727, 7);
namespace\__trap();
B7:
namespace\f48(2046730727, 11);
namespace\__trap();
B6:
namespace\f48(2046730727, 16);
namespace\__trap();
B5:
namespace\f48(2046730727, 20);
namespace\__trap();
B4:
namespace\f48(2046730727, 27);
namespace\__trap();
}
}
