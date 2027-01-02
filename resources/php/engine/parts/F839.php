<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F839 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineG0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l4 = ($__bloodpdfEngineG0 - 3152) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
$l5 = (namespace\__loadI64($l0 + 1592));
$l6 = (namespace\__loadI32($l1 + 84));
if ((!(($l6 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN)))) { goto B7; }
$l7 = (namespace\__loadI32($l0 + 1584));
$l8 = ($l7 + ((($l6 * 3152) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l9 = (namespace\__loadI328U($l8 + 3106));
$l2 = (F838::run($l2, $l9));
$l8 = (namespace\__loadI328U($l8 + 3107));
$l3 = (F838::run($l3, $l8)) & 255;
$l2 = $l2 & 255;
if ((($l2 !== $l9))) { goto B26; }
if ((($l3 === ($l8 & 255)))) { goto B25; }
B26:
F554::run($l4, $l7, $l5, $l6);
namespace\__storeI328($l4 + 3107, $l3);
namespace\__storeI328($l4 + 3106, $l2);
namespace\__storeI32($l1 + 84, (F134::run(($l0 + 1328) & 0xFFFFFFFF, $l4)));
B25:
$__bloodpdfEngineG0 = ($l4 + 3152) & 0xFFFFFFFF;
return;
B7:
namespace\f48(537781272, 5);
namespace\__trap();
}
}
