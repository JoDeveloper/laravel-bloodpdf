<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2770 {
public static function run($l0, $l1) {
$l3 = 0;
$l4 = 0.0;
$l2 = ($l1 * (1.4426950408889634)) + (105553116266496.0);
namespace\__storeF64($l0 + 8, $l2);
$l3 = (((((\unpack('q', \pack('e', $l2))[1]) & 0xFFFFFFFF)) & 63) << (3 & 31)) & 0xFFFFFFFF;
$l4 = (namespace\__loadF64((($l3 + 1292560) & 0xFFFFFFFF)));
$l2 = $l2 + (-105553116266496.0);
$l1 = ($l1 + ($l2 * (-0.693147175014019))) + ($l2 * (-5.5459262969660605E-9));
$l2 = $l1 * $l1;
$t1 = namespace\__loadF64((($l3 + 1290000) & 0xFFFFFFFF));
namespace\__storeF64($l0, $l4 + (($l4 * ($l1 + ($l2 * ((($l1 * (0.1666666666665788)) + (0.4999999999994855)) + ($l2 * (($l1 * (0.008333341995151095)) + (0.0416667233731982))))))) + $t1));
}
}
