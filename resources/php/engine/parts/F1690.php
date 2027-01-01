<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1690 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineTicks;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l3 = (namespace\__loadI32($l0 + 84));
if ((!(($l3 ^ \PHP_INT_MIN) < ($l2 ^ \PHP_INT_MIN)))) { goto B9; }
$l4 = 0;
$l1 = ($l1 + ((($l3 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if (((namespace\__loadI328U($l1 + 3095)))) { goto B7; }
if ((((namespace\__loadI328U($l1 + 3084)) === 2))) { goto B7; }
if (((F169::run($l1)) & 1)) { goto B7; }
if (((namespace\__loadI328U($l1 + 3038)))) { goto B7; }
$l3 = (namespace\__loadI328U($l0 + 102));
if ((($l3 === 0))) { goto B28; }
if ((($l3 !== 6))) { goto B7; }
$l5 = (namespace\__loadI64($l0 + 40));
$l2 = 0;
$l6 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l4 = ((namespace\__mul32((($l2 & 0xFFFFFFFF)), 104)) + 102) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l5 === $l2))) { goto B8; }
$l3 = (namespace\__loadI32($l0 + 32));
$l1 = ($l3 + $l4) & 0xFFFFFFFF;
$l2 = (\is_int($v64 = $l2 + 1) ? $v64 : namespace\__add64($l2, 1));
$l4 = ($l4 + 104) & 0xFFFFFFFF;
$t17 = ((namespace\__loadI328U($l1)) + 4294967288) & 0xFFFFFFFF;
if ($t17 === 0) { goto B53; } elseif ($t17 === 1) { continue 1; } elseif ($t17 === 2) { goto B43; } else { continue 1; }
B53:
break;
}
$t18 = namespace\__loadI64((((($l3 + $l4) & 0xFFFFFFFF) + 4294967090) & 0xFFFFFFFF) + 40);
$l7 = (\is_int($v64 = $l6 + $t18) ? $v64 : namespace\__add64($l6, $t18));
if ((!(($l7 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN)))) { goto B42; }
namespace\f45(772307136, 44);
namespace\__trap();
B43:
$l7 = (\is_int($v64 = $l6 + 1) ? $v64 : namespace\__add64($l6, 1));
if ((($l7 === 0))) { goto B6; }
B42:
$l6 = $l7;
continue 1;
}
B28:
$l2 = (namespace\__loadI64($l0 + 40));
if (((($l2 ^ \PHP_INT_MIN) < (2 ^ \PHP_INT_MIN)))) { goto B7; }
if (((((F1693::run($l0)) & 1) === 0))) { goto B79; }
$l0 = (namespace\__loadI32($l1 + 3000));
$t26 = namespace\__loadI32($l1 + 2996);
$t27 = ((($l0 > 1)) ? $l0 : 1);
$l0 = $t26;
if ((namespace\__ltu64($l2, (namespace\__add64($t27, (((($l0 > 1)) ? $l0 : 1))))))) { goto B7; }
B79:
$s0 = 1;
return $s0;
B9:
namespace\f48(772307136, 1);
namespace\__trap();
B8:
$l4 = (int)(((1 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN)));
B7:
$s0 = $l4;
return $s0;
B6:
namespace\f45(772307136, 56);
namespace\__trap();
}
}
