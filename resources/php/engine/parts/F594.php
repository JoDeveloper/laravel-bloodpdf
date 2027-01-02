<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F594 {
public static function run($l0, $l1, $l2) {
$l3 = 0;
$l4 = 0;
$l5 = 0;
if ((($l2 !== 0))) { goto B5; }
if ((((namespace\__loadI64($l1 + 16)) === 0))) { goto B8; }
namespace\f80((namespace\__loadI6432U($l1)));
B8:
namespace\__zero24($l1);
$l3 = ($l1 + 24) & 0xFFFFFFFF;
if ((((namespace\__loadI64($l1 + 40)) === 0))) { goto B19; }
namespace\f80((namespace\__loadI6432U($l3)));
B19:
namespace\__zero24($l3);
$l3 = ($l1 + 48) & 0xFFFFFFFF;
if ((((namespace\__loadI64($l1 + 64)) === 0))) { goto B30; }
namespace\f80((namespace\__loadI6432U($l3)));
B30:
$l4 = 0;
namespace\__zero24($l3 + 8);
namespace\__storeI64($l3, 0);
$l2 = 0;
goto B4;
B5:
$l5 = (namespace\__loadI64($l1 + 8));
$l4 = (F2810::run($l2));
if (((($l4 ^ \PHP_INT_MIN) < (17 ^ \PHP_INT_MIN)))) { goto B47; }
if ((namespace\__ltu64(($l5 << (3 & 63)), $l4))) { goto B47; }
if ((((namespace\__loadI64($l1 + 72)) > -1))) { goto B47; }
$l5 = namespace\__sub64($l4, (namespace\__shru64($l4, ((((262143 ^ \PHP_INT_MIN) < ($l4 ^ \PHP_INT_MIN))) ? 3 : 2))));
if ((((3758096383 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN)))) { goto B47; }
if ((!namespace\__ltu64(((\is_int($v64 = $l5 - $l2) ? $v64 : namespace\__sub64($l5, $l2))), ((($l4 >> 3) & 2305843009213693951))))) { goto B47; }
$l4 = (F2810::run($l5));
B47:
$l2 = namespace\__add64((namespace\__sub64($l4, (namespace\__add64($l2, (namespace\__shru64($l4, ((((262143 ^ \PHP_INT_MIN) < ($l4 ^ \PHP_INT_MIN))) ? 3 : 2))))))), 1);
B4:
namespace\__storeI64($l0, $l4);
namespace\__storeI64($l0 + 8, $l2);
}
}
