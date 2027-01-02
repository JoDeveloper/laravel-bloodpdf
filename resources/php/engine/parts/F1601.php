<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1601 {
public static function run($l0, $l1, $l2, $l3, $l4) {
$l6 = 0.0;
$l7 = 0;
$l5 = (\is_int($v64 = $l2 + -1) ? $v64 : namespace\__add64($l2, -1));
if (((($l2 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN)))) { goto B4; }
if ((!(($l5 ^ \PHP_INT_MIN) < ($l4 ^ \PHP_INT_MIN)))) { goto B3; }
$l6 = (namespace\__loadF64($l1));
namespace\__storeF64($l0, $l6);
$l7 = ((($l5 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF;
$t3 = namespace\__loadF64((($l1 + $l7) & 0xFFFFFFFF));
$t4 = namespace\__loadF64((($l3 + $l7) & 0xFFFFFFFF));
namespace\__storeF64($l0 + 8, ($t3 + $t4) - $l6);
return;
B4:
namespace\f45(779811090, 1);
namespace\__trap();
B3:
namespace\f48(779811090, 14);
namespace\__trap();
}
}
