<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1573 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9) {
global $__bloodpdfEngineTicks;
$l12 = 0.0;
$l9 = ((($l5 ^ \PHP_INT_MIN) < ($l9 ^ \PHP_INT_MIN))) ? $l5 : $l9;
$l9 = ((($l9 ^ \PHP_INT_MIN) < ($l8 ^ \PHP_INT_MIN))) ? $l8 : $l9;
$l5 = ((($l7 ^ \PHP_INT_MIN) < ($l8 ^ \PHP_INT_MIN))) ? $l8 : $l7;
$l10 = ($l8 & 0xFFFFFFFF);
$l6 = ($l6 + $l10) & 0xFFFFFFFF;
$l2 = ($l2 + $l10) & 0xFFFFFFFF;
$l11 = ($l10 << (3 & 31)) & 0xFFFFFFFF;
$l10 = ($l0 + $l11) & 0xFFFFFFFF;
$l0 = ($l4 + $l11) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l9 === $l8))) { goto B15; }
if ((($l5 === $l8))) { goto B14; }
if (((namespace\__loadI328U($l6)))) { goto B22; }
if ((!(($l8 ^ \PHP_INT_MIN) < ($l3 ^ \PHP_INT_MIN)))) { goto B13; }
if (((namespace\__loadI328U($l2)))) { goto B22; }
if ((!(($l8 ^ \PHP_INT_MIN) < ($l1 ^ \PHP_INT_MIN)))) { goto B12; }
$t8 = namespace\__loadF64($l10);
$l12 = (namespace\__loadF64($l0));
if (((((int)(($t8 < $l12))) === 0))) { goto B22; }
namespace\__storeF64($l10, $l12);
B22:
$l8 = (\is_int($v64 = $l8 + 1) ? $v64 : namespace\__add64($l8, 1));
$l6 = ($l6 + 1) & 0xFFFFFFFF;
$l2 = ($l2 + 1) & 0xFFFFFFFF;
$l10 = ($l10 + 8) & 0xFFFFFFFF;
$l0 = ($l0 + 8) & 0xFFFFFFFF;
continue 1;
}
B15:
return;
B14:
namespace\f48(559956254, 12);
namespace\__trap();
B13:
namespace\f48(559956254, 16);
namespace\__trap();
B12:
namespace\f48(559956254, 20);
namespace\__trap();
}
}
