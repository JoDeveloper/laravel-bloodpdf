<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1318 {
public static function run($l0, $l1) {
global $__bloodpdfEngineTicks;
$l2 = 0;
$l3 = 0;
$l4 = 0;
if ((($l1 < 33))) { goto B6; }
if ((((($l1 + 4294967169) & 0xFFFFFFFF) < 33))) { goto B6; }
if ((($l1 === 173))) { goto B6; }
if ((($l1 === 847))) { goto B6; }
if ((($l1 === 1564))) { goto B6; }
if ((($l1 === 65279))) { goto B6; }
if ((((($l1 + 4294959008) & 0xFFFFFFFF) < 10))) { goto B6; }
if ((((($l1 + 4294959093) & 0xFFFFFFFF) < 5))) { goto B6; }
if ((((($l1 + 4294959062) & 0xFFFFFFFF) < 5))) { goto B6; }
if (((($l1 & 4294967280) === 65024))) { goto B6; }
$l2 = (namespace\__loadI64($l0 + 80));
if ((((63 ^ \PHP_INT_MIN) < ($l2 ^ \PHP_INT_MIN)))) { goto B6; }
$l2 = (\is_int($v64 = $l2 + 1) ? $v64 : namespace\__add64($l2, 1));
$l3 = ($l0 + 72) & 0xFFFFFFFF;
$l0 = (namespace\__loadI32($l3));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l2 = (\is_int($v64 = $l2 + -1) ? $v64 : namespace\__add64($l2, -1));
if ((($l2 === 0))) { goto B5; }
$l4 = (namespace\__loadI32($l0));
$l0 = ($l0 + 4) & 0xFFFFFFFF;
if ((($l4 !== $l1))) { continue 1; }
break;
}
B6:
return;
B5:
namespace\__storeI32((namespace\f74($l3, 4, 2583299981)), $l1);
}
}
