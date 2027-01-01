<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F408 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineTicks;
$l3 = 0;
$l4 = 0;
$l5 = 0;
if (((($l1 & 255) === 0))) { goto B6; }
$l3 = (namespace\__loadI64($l0 + 8));
$l4 = 0;
$l1 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l4 === 14))) { goto B6; }
if ((($l3 === $l4))) { goto B5; }
$l4 = (\is_int($v64 = $l4 + 1) ? $v64 : namespace\__add64($l4, 1));
$l5 = ((namespace\__loadI32($l0)) + $l1) & 0xFFFFFFFF;
$l1 = ($l1 + 1) & 0xFFFFFFFF;
if ((((namespace\__loadI328U($l5)) !== 1))) { continue 1; }
break;
}
$l1 = (namespace\f255($l2, 24, 3167684919));
namespace\__store24($l1, 0, 88, 1051036);
$t8 = namespace\__loadI64($l2 + 8);
namespace\__storeI64($l2 + 8, (\is_int($v64 = $t8 + 1) ? $v64 : namespace\__add64($t8, 1)));
B6:
return;
B5:
namespace\f48(2089617133, 5);
namespace\__trap();
}
}
