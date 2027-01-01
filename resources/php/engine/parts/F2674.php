<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2674 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9, $l10, $l11, $l12, $l13, $l14, $l15, $l16) {
global $__bloodpdfEngineG0;
$l18 = 0;
$l19 = 0;
$l17 = ($__bloodpdfEngineG0 - 16) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l17;
F2598::run($l17, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9, $l10, $l11, $l12, $l13, $l14, $l15, $l16, 65, 90);
$l18 = (namespace\__loadI64($l17));
$l19 = (namespace\__loadI64($l17 + 8));
namespace\__storeI328($l0 + 15, (((((($l19 >> 51) & 8191)) & 0xFFFFFFFF)) & 32) | $l16);
namespace\__storeI328($l0 + 14, (((((($l19 >> 43) & 2097151)) & 0xFFFFFFFF)) & 32) | $l15);
namespace\__storeI328($l0 + 13, (((((($l19 >> 35) & 536870911)) & 0xFFFFFFFF)) & 32) | $l14);
$l16 = ($l19 & 0xFFFFFFFF);
namespace\__storeI328($l0 + 11, (($l16 >> (19 & 31)) & 32) | $l12);
namespace\__storeI328($l0 + 10, (($l16 >> (11 & 31)) & 32) | $l11);
namespace\__storeI328($l0 + 9, (($l16 >> (3 & 31)) & 32) | $l10);
namespace\__storeI328($l0 + 8, ((($l16 << (5 & 31)) & 0xFFFFFFFF) & 32) | $l9);
namespace\__storeI328($l0 + 7, (((((($l18 >> 51) & 8191)) & 0xFFFFFFFF)) & 32) | $l8);
namespace\__storeI328($l0 + 6, (((((($l18 >> 43) & 2097151)) & 0xFFFFFFFF)) & 32) | $l7);
namespace\__storeI328($l0 + 5, (((((($l18 >> 35) & 536870911)) & 0xFFFFFFFF)) & 32) | $l6);
$l16 = ($l18 & 0xFFFFFFFF);
namespace\__storeI328($l0 + 3, (($l16 >> (19 & 31)) & 32) | $l4);
namespace\__storeI328($l0 + 2, (($l16 >> (11 & 31)) & 32) | $l3);
namespace\__storeI328($l0 + 1, (($l16 >> (3 & 31)) & 32) | $l2);
namespace\__storeI328($l0, ((($l16 << (5 & 31)) & 0xFFFFFFFF) & 32) | $l1);
namespace\__storeI328($l0 + 12, (((((((($l19 >> 32) & 4294967295)) & 0xFFFFFFFF)) << (5 & 31)) & 0xFFFFFFFF) & 32) | $l13);
namespace\__storeI328($l0 + 4, (((((((($l18 >> 32) & 4294967295)) & 0xFFFFFFFF)) << (5 & 31)) & 0xFFFFFFFF) & 32) | $l5);
$__bloodpdfEngineG0 = ($l17 + 16) & 0xFFFFFFFF;
}
}
