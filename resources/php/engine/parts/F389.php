<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F389 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineTicks;
$l4 = 0;
if (((($l2 & 255) === 0))) { goto B4; }
$l4 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l4 === 14))) { goto B4; }
if ((($l1 === $l4))) { goto B3; }
$l4 = (\is_int($v64 = $l4 + 1) ? $v64 : namespace\__add64($l4, 1));
$l2 = (namespace\__loadI328U($l0));
$l0 = ($l0 + 1) & 0xFFFFFFFF;
if ((($l2 !== 1))) { continue 1; }
break;
}
$l0 = (namespace\f249($l3, 24, 3167684919));
namespace\__store24($l0, 0, 88, 1051059);
$t6 = namespace\__loadI64($l3 + 8);
namespace\__storeI64($l3 + 8, (\is_int($v64 = $t6 + 1) ? $v64 : namespace\__add64($t6, 1)));
B4:
return;
B3:
namespace\f48(2089617133, 5);
namespace\__trap();
}
}
