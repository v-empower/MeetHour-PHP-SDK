<?php

namespace MeetHourApp\Client;

use GuzzleHttp\Psr7\Utils;
use MeetHourApp\Exceptions\MeetHourException;
use Psr\Http\Message\StreamInterface;

/**
 * A file to send with an endpoint that takes one (updateRegistration's banner, uploadRegistrationMedia's file).
 *
 *     $client->webinars->updateRegistration(['meeting_id' => $id, 'banner' => '/path/to/banner.png']);
 *     $client->webinars->uploadRegistrationMedia(['meeting_id' => $id, 'kind' => 'photo',
 *         'file' => Upload::fromContents($bytes, 'speaker.jpg', 'image/jpeg')]);
 *
 * A path, a stream resource, a PSR-7 stream or an SplFileInfo works too; this class is for bytes in memory or to
 * set the file name and type.
 */
final class Upload
{
    /** @var StreamInterface|string|resource */
    private $contents;
    /** @var string */
    private $filename;
    /** @var string|null */
    private $contentType;

    /**
     * @param StreamInterface|string|resource $contents The bytes, a stream resource or a PSR-7 stream.
     */
    public function __construct($contents, string $filename, ?string $contentType = null)
    {
        $this->contents = $contents;
        $this->filename = $filename;
        $this->contentType = $contentType;
    }

    public static function fromPath(string $path, ?string $filename = null, ?string $contentType = null): self
    {
        if (!is_file($path) || !is_readable($path)) {
            throw new MeetHourException(sprintf('Cannot read the file "%s".', $path));
        }

        return new self(Utils::tryFopen($path, 'rb'), $filename !== null ? $filename : basename($path), $contentType);
    }

    public static function fromContents(string $bytes, string $filename, ?string $contentType = null): self
    {
        return new self($bytes, $filename, $contentType);
    }

    /**
     * @param mixed $value A path, a resource, a PSR-7 stream, an SplFileInfo or an Upload.
     */
    public static function from($value, string $field): self
    {
        if ($value instanceof self) {
            return $value;
        }
        if ($value instanceof \SplFileInfo) {
            return self::fromPath($value->getPathname());
        }
        if (is_string($value)) {
            return self::fromPath($value);
        }
        if ($value instanceof StreamInterface || is_resource($value)) {
            $uri = $value instanceof StreamInterface ? $value->getMetadata('uri') : stream_get_meta_data($value)['uri'];
            $name = is_string($uri) && $uri !== '' && strpos($uri, '://') === false ? basename($uri) : $field;

            return new self($value, $name);
        }

        throw new MeetHourException(sprintf(
            'The "%s" field takes a file: a path, a resource, a PSR-7 stream, an SplFileInfo or a %s.',
            $field,
            self::class
        ));
    }

    public function getFilename(): string
    {
        return $this->filename;
    }

    public function getContentType(): ?string
    {
        return $this->contentType;
    }

    /**
     * The contents as a stream, at its start (a retry after a token refresh sends the file again).
     */
    public function stream(): StreamInterface
    {
        $stream = Utils::streamFor($this->contents);
        if ($stream->isSeekable()) {
            $stream->rewind();
        }

        return $stream;
    }
}
