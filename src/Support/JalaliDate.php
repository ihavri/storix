<?php

declare(strict_types=1);

namespace Storix\Support;

use DateTimeImmutable;
use DateTimeInterface;
use Morilog\Jalali\Jalalian;
use Throwable;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Centralized helper for Jalali date display.
 *
 * Storage must remain Gregorian/standard.
 * This helper is only responsible for localized display.
 */
final class JalaliDate {

	/**
	 * Convert a Unix timestamp to Jalali formatted string.
	 */
	public static function from_timestamp( ?int $timestamp, string $format = 'Y/m/d H:i' ): string {
		if ( empty( $timestamp ) ) {
			return '';
		}

		try {
			$date_time = new DateTimeImmutable( '@' . $timestamp );
			$date_time = $date_time->setTimezone( wp_timezone() );

			return Jalalian::fromDateTime( $date_time )->format( $format );
		} catch ( Throwable $e ) {
			return '';
		}
	}

	/**
	 * Convert a MySQL or generic datetime string to Jalali.
	 */
	public static function from_datetime_string( ?string $datetime, string $format = 'Y/m/d H:i' ): string {
		if ( empty( $datetime ) ) {
			return '';
		}

		try {
			$date_time = new DateTimeImmutable( $datetime, wp_timezone() );

			return Jalalian::fromDateTime( $date_time )->format( $format );
		} catch ( Throwable $e ) {
			return '';
		}
	}

	/**
	 * Convert DateTimeInterface to Jalali.
	 */
	public static function from_datetime_object( ?DateTimeInterface $date_time, string $format = 'Y/m/d H:i' ): string {
		if ( ! $date_time ) {
			return '';
		}

		try {
			return Jalalian::fromDateTime( $date_time )->format( $format );
		} catch ( Throwable $e ) {
			return '';
		}
	}

	/**
	 * Alias: timestamp to Jalali.
	 */
	public static function timestamp_to_jalali( int $timestamp, string $format = 'Y/m/d H:i' ): string {
		return self::from_timestamp( $timestamp, $format );
	}

	/**
	 * Alias: MySQL datetime to Jalali.
	 */
	public static function mysql_to_jalali( ?string $mysql_datetime, string $format = 'Y/m/d H:i' ): string {
		return self::from_datetime_string( $mysql_datetime, $format );
	}
}
