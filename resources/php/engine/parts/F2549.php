<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2549 {
public static function run($l0) {
$l2 = 0;
$l3 = 0;
$l1 = (namespace\__loadI64($l0 + 472));
if ((($l1 === 0))) { goto B4; }
$l1 = (\is_int($v64 = $l1 + -1) ? $v64 : namespace\__add64($l1, -1));
namespace\__storeI64($l0 + 472, $l1);
$l2 = ((namespace\__loadI32($l0 + 464)) + (((($l1 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$l3 = (namespace\__loadI3216U($l2));
if (((((namespace\__loadI328U($l2 + 2)) & 1) === 0))) { goto B17; }
$l2 = (namespace\__loadI32($l0 + 544));
if (($l2)) { goto B16; }
B17:
$t8 = namespace\__loadI3216U($l0 + 580);
if ((($l3 !== $t8))) { goto B26; }
$l2 = (namespace\__loadI32($l0 + 552));
if (($l2)) { goto B15; }
B26:
$t12 = namespace\__loadI3216U($l0 + 582);
if ((($l3 !== $t12))) { goto B4; }
$l3 = (namespace\__loadI32($l0 + 556));
if ((($l3 === 0))) { goto B4; }
namespace\__storeI32($l0 + 556, ($l3 + 4294967295) & 0xFFFFFFFF);
return;
B16:
namespace\__storeI32($l0 + 544, ($l2 + 4294967295) & 0xFFFFFFFF);
$t16 = namespace\__loadI64($l0 + 400);
if ((!(($l3 ^ \PHP_INT_MIN) < ($t16 ^ \PHP_INT_MIN)))) { goto B3; }
if (((((F299::run(((namespace\__loadI32($l0 + 392)) + ((($l3 * 24) & 0xFFFFFFFF))) & 0xFFFFFFFF, 1248432)) & 1) === 0))) { goto B4; }
$l3 = (namespace\__loadI32($l0 + 548));
if ((($l3 === 0))) { goto B4; }
namespace\__storeI32($l0 + 548, ($l3 + 4294967295) & 0xFFFFFFFF);
return;
B15:
namespace\__storeI32($l0 + 552, ($l2 + 4294967295) & 0xFFFFFFFF);
B4:
return;
B3:
namespace\f48(1889444035, 43);
namespace\__trap();
}
}
