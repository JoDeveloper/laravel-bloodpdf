<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2608 {
public static function run($l0, $l1, $l2, $l3, $l4) {
$l7 = 0;
$l8 = 0;
$l5 = 2;
$l6 = ((($l3 ^ \PHP_INT_MIN) < ($l1 ^ \PHP_INT_MIN))) ? $l3 : $l1;
$l3 = (namespace\__loadI64($l2));
if ((!(($l3 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN)))) { goto B4; }
$l7 = (\is_int($v64 = $l6 - $l3) ? $v64 : namespace\__sub64($l6, $l3));
if ((((1 ^ \PHP_INT_MIN) < ($l7 ^ \PHP_INT_MIN)))) { goto B10; }
$s0 = ($l4 & 255) ? 1 : 2;
return $s0;
B10:
$l8 = (namespace\__loadI328U((((($l0 + (($l3 & 0xFFFFFFFF))) & 0xFFFFFFFF) + 1) & 0xFFFFFFFF)));
if ((($l8 === 117))) { goto B17; }
namespace\__storeI64($l2, (\is_int($v64 = $l3 + 2) ? $v64 : namespace\__add64($l3, 2)));
$l1 = 42949672960;
$t5 = ($l8 + 4294967186) & 0xFFFFFFFF;
if ($t5 === 0) { goto B25; } elseif ($t5 === 1) { goto B30; } elseif ($t5 === 2) { goto B30; } elseif ($t5 === 3) { goto B30; } elseif ($t5 === 4) { goto B27; } elseif ($t5 === 5) { goto B30; } elseif ($t5 === 6) { goto B26; } else { goto B31; }
B31:
$t6 = ($l8 + 4294967198) & 0xFFFFFFFF;
if ($t6 === 0) { goto B28; } elseif ($t6 === 1) { goto B30; } elseif ($t6 === 2) { goto B30; } elseif ($t6 === 3) { goto B30; } elseif ($t6 === 4) { goto B29; } else { goto B35; }
B35:
if ((($l8 === 34))) { goto B39; }
if ((($l8 === 92))) { goto B39; }
if ((($l8 !== 47))) { goto B30; }
B39:
$l1 = $l8;
$l3 = 0;
goto B24;
B30:
$l1 = 2;
goto B25;
B29:
$l1 = 51539607552;
goto B25;
B28:
$l1 = 34359738368;
goto B25;
B27:
$l1 = 55834574848;
goto B25;
B26:
$l1 = 38654705664;
B25:
$l3 = $l1 & 2;
$l1 = (($l1 >> 32) & 4294967295);
B24:
$s0 = ($l1 << (32 & 63)) | $l3;
return $s0;
B17:
if ((((5 ^ \PHP_INT_MIN) < ($l7 ^ \PHP_INT_MIN)))) { goto B71; }
if (((($l4 & 255) === 0))) { goto B4; }
$s0 = (F2609::run($l0, $l1, (\is_int($v64 = $l3 + 2) ? $v64 : namespace\__add64($l3, 2)), $l6));
return $s0;
B71:
$l5 = 2;
$l4 = (F2610::run($l0, $l1, (\is_int($v64 = $l3 + 2) ? $v64 : namespace\__add64($l3, 2))));
if ((($l4 === 4294967295))) { goto B4; }
$l7 = (\is_int($v64 = $l3 + 6) ? $v64 : namespace\__add64($l3, 6));
namespace\__storeI64($l2, $l7);
if ((((($l4 + 4294909952) & 0xFFFFFFFF) > 4294965247))) { goto B87; }
$s0 = $l4 << (32 & 63);
return $s0;
B87:
$l5 = 281462091808768;
if ((($l4 > 56319))) { goto B4; }
if ((namespace\__ltu64(((\is_int($v64 = $l6 - $l7) ? $v64 : namespace\__sub64($l6, $l7))), 6))) { goto B4; }
$l8 = ($l0 + (($l7 & 0xFFFFFFFF))) & 0xFFFFFFFF;
if ((((namespace\__loadI328U($l8)) !== 92))) { goto B4; }
if ((((namespace\__loadI328U((($l8 + 1) & 0xFFFFFFFF))) !== 117))) { goto B4; }
$l0 = (F2610::run($l0, $l1, (\is_int($v64 = $l3 + 8) ? $v64 : namespace\__add64($l3, 8))));
if ((((($l0 + 4294909952) & 0xFFFFFFFF) < 4294966272))) { goto B4; }
namespace\__storeI64($l2, (\is_int($v64 = $l3 + 12) ? $v64 : namespace\__add64($l3, 12)));
$l5 = ((((((($l4 << (10 & 31)) & 0xFFFFFFFF) + $l0) & 0xFFFFFFFF) + 4238353408) & 0xFFFFFFFF)) << (32 & 63);
B4:
return $l5;
}
}
