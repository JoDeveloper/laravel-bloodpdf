<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1653 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineTicks;
$l4 = 0;
$l5 = 0;
$l2 = (\is_int($v64 = $l2 + 1) ? $v64 : namespace\__add64($l2, 1));
$l1 = ($l1 + 4294967184) & 0xFFFFFFFF;
$l3 = ($l0 + 8) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l2 = (\is_int($v64 = $l2 + -1) ? $v64 : namespace\__add64($l2, -1));
if (((((int)(($l2 === 0))) === 0))) { goto B10; }
$l1 = 0;
goto B7;
B10:
$l4 = ($l1 + 112) & 0xFFFFFFFF;
$l5 = ($l1 + 112) & 0xFFFFFFFF;
$l1 = $l5;
if ((((namespace\__loadI328U($l4)) !== 11))) { continue 1; }
break;
}
namespace\__storeI64($l3 + 16, (namespace\__loadI64($l5 + 24)));
namespace\__storeI64($l3, (namespace\__loadI64($l5 + 8)));
namespace\__storeI64($l3 + 8, (namespace\__loadI64($l5 + 16)));
$l1 = (namespace\__loadI328U($l5 + 32));
$l2 = (namespace\__loadI64($l0 + 24));
if ((($l2 > 0))) { goto B34; }
if ((($l2 !== -5764607523034234880))) { goto B33; }
B34:
namespace\f115($l3);
B33:
namespace\__storeI328($l0 + 32, $l1);
$l1 = 1;
B7:
namespace\__storeI328($l0, $l1);
}
}
