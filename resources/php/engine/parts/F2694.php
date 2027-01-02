<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2694 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineG0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l13 = 0;
$l14 = 0;
$l15 = 0;
$l16 = 0;
$l17 = 0;
$l18 = 0;
$l19 = 0;
$l20 = 0;
$l21 = 0;
$l22 = 0;
$l6 = ($__bloodpdfEngineG0 - 96) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l6;
namespace\__storeI64($l6 + 88, $l5);
namespace\__storeI64($l6 + 80, $l4);
namespace\__storeI64($l6 + 72, 8);
namespace\__storeI64($l6 + 64, 336);
namespace\__storeI64($l6 + 56, 32);
$l5 = $l2 << (16 & 63);
$l7 = $l5 | 3;
$l8 = $l5 | $l3;
$l9 = ($l1 & 0xFFFFFFFF);
$l10 = ($l9 + 56) & 0xFFFFFFFF;
$l11 = ($l9 + 48) & 0xFFFFFFFF;
$l12 = ($l9 + 40) & 0xFFFFFFFF;
$l13 = ($l9 + 32) & 0xFFFFFFFF;
$l14 = ($l9 + 24) & 0xFFFFFFFF;
$l15 = ($l9 + 16) & 0xFFFFFFFF;
$l16 = ($l9 + 8) & 0xFFFFFFFF;
$l17 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l5 = (namespace\__loadI64($l9));
if (((((($l5 >> 16) & 281474976710655)) !== $l2))) { goto B38; }
$l18 = $l5 & 65535;
if ((($l18 === 0))) { goto B38; }
$l4 = (namespace\__loadI64($l10));
namespace\__storeI64($l6 + 48, $l4);
namespace\__storeI64($l6 + 40, (namespace\__loadI64($l11)));
$l19 = (namespace\__loadI64($l12));
namespace\__storeI64($l6 + 32, $l19);
namespace\__storeI64($l6 + 24, (namespace\__loadI64($l13)));
namespace\__storeI64($l6 + 16, (namespace\__loadI64($l14)));
namespace\__storeI64($l6 + 8, (namespace\__loadI64($l15)));
$l20 = (namespace\__loadI64($l16));
namespace\__storeI64($l6, $l20);
if ((($l3 !== 1))) { goto B71; }
if ((($l4 === 4777280506599853908))) { goto B69; }
if ((($l4 !== 4777280506600573010))) { goto B70; }
$l21 = 1;
goto B67;
B71:
if ((($l4 === 4777280506599853908))) { goto B68; }
if ((($l4 === 4777280506600573010))) { goto B68; }
B70:
$l21 = 0;
goto B67;
B69:
$l22 = (namespace\__loadI64(0 + 1299448));
$l21 = ((int)(($l22 !== 0))) & ((int)(($l19 === $l22)));
goto B67;
B68:
$l22 = (namespace\__loadI64(0 + 1299448));
$l21 = ((int)(($l22 !== 0))) & ((int)(($l19 === $l22)));
B67:
if ((($l18 === $l3))) { goto B98; }
if (((((((namespace\__loadI64($l9)) >> 16) & 281474976710655)) !== $l2))) { goto B38; }
if (((((F2695::run(($l6 + 56) & 0xFFFFFFFF, $l6, $l21)) & 1) === 0))) { goto B38; }
$l17 = (((int)(($l3 === 1))) & ((int)((($l5 & 65534) === 2))));
goto B38;
B98:
if (((((((namespace\__loadI64($l9)) >> 16) & 281474976710655)) !== $l2))) { goto B38; }
if (((((F2695::run(($l6 + 56) & 0xFFFFFFFF, $l6, $l21)) & 1) === 0))) { goto B38; }
$l5 = (namespace\__loadI64($l9));
namespace\__storeI64($l9, (($l5 === $l8)) ? $l7 : $l5);
if ((($l5 !== $l8))) { goto B120; }
if ((($l4 !== 4777280506600573010))) { goto B40; }
$l5 = (\is_int($v64 = $l1 + 40) ? $v64 : namespace\__add64($l1, 40));
if (((($l5 ^ \PHP_INT_MIN) < ($l1 ^ \PHP_INT_MIN)))) { goto B119; }
$l5 = (namespace\__loadI64((($l5 & 0xFFFFFFFF))));
if ((($l3 === 1))) { goto B130; }
$l3 = (namespace\__loadI64(0 + 1299448));
if ((($l3 === 0))) { goto B39; }
if ((($l5 !== $l3))) { goto B39; }
goto B40;
B130:
if ((($l5 === 0))) { goto B40; }
goto B39;
B120:
if ((($l3 === 1))) { continue 1; }
goto B38;
B119:
break;
}
namespace\f45(2108502254, 10);
namespace\__trap();
B40:
if (((((F2689::run($l20, $l2)) & 1) === 0))) { goto B39; }
$l17 = $l20;
goto B38;
B39:
namespace\__storeI64($l9, $l8);
B38:
namespace\__storeI64($l0, $l17);
namespace\__storeI64($l0 + 8, -1);
$__bloodpdfEngineG0 = ($l6 + 96) & 0xFFFFFFFF;
}
}
