<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F462 {
public static function run($l0) {
global $__bloodpdfEngineTicks;
$l1 = 0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
if ((((namespace\__loadI64($l0 + 2872)) === 0))) { goto B10; }
$l1 = (namespace\__loadI64($l0 + 2696));
$l2 = 0;
$l3 = 0;
$l4 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l1 === $l4))) { goto B10; }
$t4 = namespace\__loadI64($l0 + 2696);
if ((!(($l4 ^ \PHP_INT_MIN) < ($t4 ^ \PHP_INT_MIN)))) { goto B9; }
$l5 = ((namespace\__loadI32($l0 + 2688)) + $l2) & 0xFFFFFFFF;
if ((((namespace\__loadI328U((($l5 + 96) & 0xFFFFFFFF))) !== 1))) { goto B26; }
if ((((namespace\__loadI64($l0 + 2872)) === 0))) { goto B8; }
$t11 = namespace\__loadF64($l5);
$l6 = (namespace\__loadI32($l0 + 2864));
$t13 = namespace\__loadF64($l6 + 808);
$t14 = namespace\__loadF64((($l5 + 8) & 0xFFFFFFFF));
$t15 = namespace\__loadF64($l6 + 816);
F668::run($l0, $l3, 0, $t11 + $t13, $t14 + $t15);
B26:
$l4 = (\is_int($v64 = $l4 + 1) ? $v64 : namespace\__add64($l4, 1));
$l2 = ($l2 + 104) & 0xFFFFFFFF;
$l3 = ($l3 + 1) & 0xFFFFFFFF;
continue 1;
}
B10:
return;
B9:
namespace\f48(2028290790, 17);
namespace\__trap();
B8:
namespace\f48(2028290790, 39);
namespace\__trap();
}
}
