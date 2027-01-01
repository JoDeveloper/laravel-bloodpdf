<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F624 {
public static function run($l0, $l1) {
global $__bloodpdfEngineTicks;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l2 = 0;
if ((($l1 === 0))) { goto B7; }
$l3 = 0;
$l4 = 102;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l1 !== $l3))) { goto B14; }
$l2 = 1;
goto B7;
B14:
$t2 = namespace\__loadI64($l0 + 40);
if ((!(($l3 ^ \PHP_INT_MIN) < ($t2 ^ \PHP_INT_MIN)))) { goto B20; }
$l3 = (\is_int($v64 = $l3 + 1) ? $v64 : namespace\__add64($l3, 1));
$l5 = ((namespace\__loadI32($l0 + 32)) + $l4) & 0xFFFFFFFF;
$l4 = ($l4 + 104) & 0xFFFFFFFF;
if ((((namespace\__loadI328U($l5)) === 3))) { continue 1; }
goto B7;
B20:
break;
}
namespace\f48(912098310, 17);
namespace\__trap();
B7:
return $l2;
}
}
