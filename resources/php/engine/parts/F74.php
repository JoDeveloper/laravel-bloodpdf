<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F74 {
public static function run($l0, $l1) {
global $__bloodpdfEngineTicks;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
if ((($l1 > 127))) { goto B14; }
$l2 = (namespace\__loadI64((($l0 + 384) & 0xFFFFFFFF)));
if ((($l2 === 0))) { goto B14; }
if ((!(($l1 ^ \PHP_INT_MIN) < ($l2 ^ \PHP_INT_MIN)))) { goto B13; }
$l3 = (namespace\__loadI3216U((((namespace\__loadI32($l0 + 376)) + (($l1 << (1 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)));
goto B10;
B14:
if (((($l1 & 4294967040) !== 1536))) { goto B30; }
$l2 = (namespace\__loadI64((($l0 + 432) & 0xFFFFFFFF)));
if ((($l2 === 0))) { goto B12; }
$l1 = ($l1 + 4294965760) & 0xFFFFFFFF;
if ((!(($l1 ^ \PHP_INT_MIN) < ($l2 ^ \PHP_INT_MIN)))) { goto B29; }
$s0 = (namespace\__loadI3216U((((namespace\__loadI32($l0 + 424)) + (($l1 << (1 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)));
return $s0;
B30:
if ((($l1 > 255))) { goto B12; }
$l2 = (namespace\__loadI64((($l0 + 456) & 0xFFFFFFFF)));
if (((((int)(($l2 === 0))) === 0))) { goto B47; }
$l4 = 1;
goto B11;
B47:
$l1 = ($l1 + 4294967168) & 0xFFFFFFFF;
if ((!(($l1 ^ \PHP_INT_MIN) < ($l2 ^ \PHP_INT_MIN)))) { goto B28; }
$s0 = (namespace\__loadI3216U((((namespace\__loadI32($l0 + 448)) + (($l1 << (1 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)));
return $s0;
B29:
namespace\f48(1987815410, 31);
namespace\__trap();
B28:
namespace\f48(1987815410, 49);
namespace\__trap();
B13:
namespace\f48(1987815410, 11);
namespace\__trap();
B12:
$l4 = 0;
B11:
$l5 = (namespace\__loadI64((($l0 + 168) & 0xFFFFFFFF)));
if ((($l5 === 0))) { goto B76; }
$l2 = 0;
$l6 = $l5;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if (((($l2 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN)))) { goto B85; }
$s0 = 0;
return $s0;
B85:
$l7 = namespace\__add64((namespace\__shru64(((\is_int($v64 = $l6 - $l2) ? $v64 : namespace\__sub64($l6, $l2))), 1)), $l2);
if ((!(($l7 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN)))) { goto B75; }
$l3 = ((namespace\__loadI32($l0 + 160)) + (namespace\__mul32((($l7 & 0xFFFFFFFF)), 12))) & 0xFFFFFFFF;
$l4 = (namespace\__loadI32($l3));
if ((($l1 >= $l4))) { goto B94; }
$l6 = $l7;
continue 1;
B94:
$t25 = namespace\__loadI32($l3 + 4);
if ((($l1 <= $t25))) { goto B104; }
$l2 = (\is_int($v64 = $l7 + 1) ? $v64 : namespace\__add64($l7, 1));
continue 1;
B104:
break;
}
$l2 = namespace\__add64((namespace\__loadI6432U($l3 + 8)), ((($l1 - $l4) & 0xFFFFFFFF)));
$t28 = namespace\__loadI6416U($l0 + 772);
$s0 = ((($l2 ^ \PHP_INT_MIN) < ($t28 ^ \PHP_INT_MIN))) ? (($l2 & 0xFFFFFFFF)) : 0;
return $s0;
B76:
if ((($l1 > 65535))) { goto B119; }
$l5 = (namespace\__loadI64((($l0 + 144) & 0xFFFFFFFF)));
if ((($l5 === 0))) { goto B119; }
$l2 = 0;
$l4 = $l1 & 65535;
$l6 = $l5;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l3 = 0;
if ((!(($l2 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN)))) { goto B10; }
$l7 = namespace\__add64((namespace\__shru64(((\is_int($v64 = $l6 - $l2) ? $v64 : namespace\__sub64($l6, $l2))), 1)), $l2);
if ((!(($l7 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN)))) { goto B74; }
$l8 = ((namespace\__loadI32($l0 + 136)) + (namespace\__mul32((($l7 & 0xFFFFFFFF)), 12))) & 0xFFFFFFFF;
if ((((namespace\__loadI3216U($l8 + 6)) >= $l4))) { goto B137; }
$l2 = (\is_int($v64 = $l7 + 1) ? $v64 : namespace\__add64($l7, 1));
continue 1;
B137:
$l6 = $l7;
$l9 = (namespace\__loadI3216U($l8 + 4));
if ((($l9 > $l4))) { continue 1; }
break;
}
$l4 = (namespace\__loadI3216U($l8 + 8));
$l2 = (namespace\__loadI6416U($l8 + 10));
if ((($l2 !== 0))) { goto B155; }
$l1 = ($l4 + $l1) & 0xFFFFFFFF;
$t42 = namespace\__loadI3216U($l0 + 772);
$s0 = ((($l1 & 65535) < $t42)) ? $l1 : 0;
return $s0;
B155:
$t43 = namespace\__loadI6432U($l8);
$l2 = namespace\__add64((namespace\__add64(((((($l1 - $l9) & 0xFFFFFFFF)) & 65535) << (1 & 63)), $t43)), $l2);
$l1 = (namespace\__loadI32($l0 + 744));
if ((($l1 === 0))) { goto B168; }
$l7 = $l1;
goto B167;
B168:
$l7 = (namespace\__loadI64($l0 + 48));
B167:
if ((namespace\__ltu64($l7, ((\is_int($v64 = $l2 + 2) ? $v64 : namespace\__add64($l2, 2)))))) { goto B10; }
$t48 = namespace\__loadI32($l0 + 40);
$l7 = (namespace\__loadI64($l0 + 48));
$l1 = (namespace\f720((($l7 === 0)) ? 1299584 : $t48, $l7, $l2));
if (((($l1 & 65535) === 0))) { goto B10; }
$l1 = ($l1 + $l4) & 0xFFFFFFFF;
$t52 = namespace\__loadI3216U($l0 + 772);
$s0 = ((($l1 & 65535) < $t52)) ? $l1 : 0;
return $s0;
B119:
$l3 = 0;
if ((($l4 === 0))) { goto B10; }
if ((((namespace\__loadI64($l0 + 192)) !== 256))) { goto B10; }
$s0 = (namespace\__loadI328U((((namespace\__loadI32($l0 + 184)) + $l1) & 0xFFFFFFFF)));
return $s0;
B75:
namespace\f48(1987815410, 83);
namespace\__trap();
B74:
namespace\f48(1987815410, 165);
namespace\__trap();
B10:
return $l3;
}
}
