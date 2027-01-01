<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2629 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineG0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l6 = ($__bloodpdfEngineG0 - 16) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l6;
namespace\__storeI64($l6 + 8, $l3);
$l7 = $l4 & 255;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((!(($l3 ^ \PHP_INT_MIN) < ($l2 ^ \PHP_INT_MIN)))) { goto B23; }
$l8 = ($l1 + (($l3 & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l9 = (namespace\__loadI328U($l8));
if ((($l9 !== 34))) { goto B26; }
$l10 = (\is_int($v64 = $l3 + 1) ? $v64 : namespace\__add64($l3, 1));
$l11 = 0;
goto B13;
B26:
$l10 = 0;
$l11 = 2;
if ((($l9 < 32))) { goto B13; }
if ((($l9 !== 92))) { goto B22; }
namespace\__storeI328($l5, 1);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((!(($l3 ^ \PHP_INT_MIN) < ($l2 ^ \PHP_INT_MIN)))) { continue 2; }
$l9 = ($l1 + (($l3 & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l8 = (namespace\__loadI328U($l9));
if ((($l8 === 92))) { goto B47; }
if ((($l8 === 34))) { continue 2; }
$l3 = (F2623::run($l1, $l2, $l3));
goto B21;
B47:
$l12 = (\is_int($v64 = $l2 - $l3) ? $v64 : namespace\__sub64($l2, $l3));
if ((((1 ^ \PHP_INT_MIN) < ($l12 ^ \PHP_INT_MIN)))) { goto B59; }
$l11 = ($l4 & 255) ? 1 : 2;
goto B13;
B59:
$l9 = (namespace\__loadI328U((($l9 + 1) & 0xFFFFFFFF)));
$t12 = ($l9 + 4294967186) & 0xFFFFFFFF;
if ($t12 === 0) { goto B67; } elseif ($t12 === 1) { goto B13; } elseif ($t12 === 2) { goto B13; } elseif ($t12 === 3) { goto B13; } elseif ($t12 === 4) { goto B67; } elseif ($t12 === 5) { goto B13; } elseif ($t12 === 6) { goto B67; } elseif ($t12 === 7) { goto B66; } else { goto B68; }
B68:
$t13 = ($l9 + 4294967198) & 0xFFFFFFFF;
if ($t13 === 0) { goto B67; } elseif ($t13 === 1) { goto B13; } elseif ($t13 === 2) { goto B13; } elseif ($t13 === 3) { goto B13; } elseif ($t13 === 4) { goto B67; } else { goto B74; }
B74:
if ((($l9 === 34))) { goto B67; }
if ((($l9 === 47))) { goto B67; }
if ((($l9 !== 92))) { goto B13; }
B67:
$l3 = (\is_int($v64 = $l3 + 2) ? $v64 : namespace\__add64($l3, 2));
namespace\__storeI64($l6 + 8, $l3);
continue 1;
B66:
if ((($l7 === 0))) { goto B89; }
$t19 = (((F2602::run($l1, $l2, ($l6 + 8) & 0xFFFFFFFF, $l2, 1)) & 0xFFFFFFFF)) & 255;
if ($t19 === 0) { goto B93; } elseif ($t19 === 1) { goto B92; } else { goto B13; }
B93:
$l3 = (namespace\__loadI64($l6 + 8));
continue 1;
B92:
$l11 = 1;
goto B13;
B89:
if (((($l12 ^ \PHP_INT_MIN) < (6 ^ \PHP_INT_MIN)))) { goto B13; }
if ((((F2604::run($l1, $l2, (\is_int($v64 = $l3 + 2) ? $v64 : namespace\__add64($l3, 2)))) !== 4294967295))) { goto B107; }
$l11 = 2;
goto B13;
B107:
$l3 = (\is_int($v64 = $l3 + 6) ? $v64 : namespace\__add64($l3, 6));
namespace\__storeI64($l6 + 8, $l3);
continue 1;
}
B23:
$l11 = ($l4 & 255) ? 1 : 2;
$l10 = 0;
goto B13;
B22:
$l12 = (F2619::run($l1, $l2, $l3));
if (((($l12 ^ \PHP_INT_MIN) < ($l2 ^ \PHP_INT_MIN)))) { goto B123; }
if (((($l4 & 255) === 0))) { goto B13; }
$l2 = (\is_int($v64 = $l2 - $l3) ? $v64 : namespace\__sub64($l2, $l3));
$l3 = (\is_int($v64 = $l2 + -1) ? $v64 : namespace\__add64($l2, -1));
$l9 = (namespace\__loadI328S((($l8 + (($l3 & 0xFFFFFFFF))) & 0xFFFFFFFF)));
if (((($l9 >= 0x80000000 ? $l9 - 0x100000000 : $l9) > namespace\__s32(4294967295)))) { goto B15; }
if (((((($l9 + 62) & 0xFFFFFFFF) & 255) < 51))) { goto B136; }
if ((($l2 === 1))) { goto B15; }
if ((($l9 > 4294967231))) { goto B15; }
$l3 = (\is_int($v64 = $l2 + -2) ? $v64 : namespace\__add64($l2, -2));
$l1 = (namespace\__loadI328S((($l8 + (($l3 & 0xFFFFFFFF))) & 0xFFFFFFFF)));
if (((($l1 >= 0x80000000 ? $l1 - 0x100000000 : $l1) < namespace\__s32(4294967232)))) { goto B143; }
if (((((($l1 + 32) & 0xFFFFFFFF) & 255) > 20))) { goto B15; }
if ((($l9 < ((($l1 === 4294967264)) ? 4294967200 : ((($l1 === 4294967280)) ? 4294967184 : 4294967168))))) { goto B15; }
if ((($l9 > ((($l1 === 4294967277)) ? 4294967199 : ((($l1 === 4294967284)) ? 4294967183 : 4294967231))))) { goto B15; }
goto B136;
B143:
$l3 = 2;
if (((($l2 ^ \PHP_INT_MIN) < (3 ^ \PHP_INT_MIN)))) { goto B136; }
$l3 = (\is_int($v64 = $l2 + -3) ? $v64 : namespace\__add64($l2, -3));
$l9 = (namespace\__loadI328U((($l8 + (($l3 & 0xFFFFFFFF))) & 0xFFFFFFFF)));
if (((((($l9 + 16) & 0xFFFFFFFF) & 255) > 4))) { goto B15; }
$l9 = $l9 & 255;
if ((($l1 < ((($l9 === 240)) ? 4294967184 : 4294967168)))) { goto B15; }
if ((($l1 > ((($l9 === 244)) ? 4294967183 : 4294967231)))) { goto B15; }
B136:
if (((($l2 ^ \PHP_INT_MIN) < ($l3 ^ \PHP_INT_MIN)))) { goto B18; }
goto B14;
B123:
$l9 = (namespace\__loadI328U((($l1 + (($l12 & 0xFFFFFFFF))) & 0xFFFFFFFF)));
if ((($l9 < 32))) { goto B13; }
if (((($l12 ^ \PHP_INT_MIN) < ($l3 ^ \PHP_INT_MIN)))) { goto B17; }
if (((((F2626::run($l8, (\is_int($v64 = $l12 - $l3) ? $v64 : namespace\__sub64($l12, $l3)))) & 1) === 0))) { goto B13; }
if ((($l9 === 34))) { goto B16; }
$l3 = $l12;
B21:
namespace\__storeI64($l6 + 8, $l3);
continue 1;
}
B18:
namespace\f48(29500490, 179);
namespace\__trap();
B17:
namespace\f48(29500490, 195);
namespace\__trap();
B16:
$l10 = (\is_int($v64 = $l12 + 1) ? $v64 : namespace\__add64($l12, 1));
$l11 = 0;
goto B13;
B15:
$l3 = $l2;
B14:
$l11 = ((F2626::run($l8, $l3)) & 1) ? 1 : 2;
B13:
namespace\__storeI64($l0 + 8, $l10);
namespace\__storeI64($l0, $l11);
$__bloodpdfEngineG0 = ($l6 + 16) & 0xFFFFFFFF;
}
}
