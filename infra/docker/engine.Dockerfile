# syntax=docker/dockerfile:1.7

FROM rust:1.100-alpine AS dev
RUN apk add --no-cache musl-dev pkgconfig openssl-dev openssl-libs-static \
    && cargo install cargo-watch --locked
WORKDIR /app
CMD ["cargo", "watch", "-x", "run --bin api"]

FROM rust:1.100-alpine AS builder
RUN apk add --no-cache musl-dev pkgconfig openssl-dev openssl-libs-static
WORKDIR /app
COPY engine/ /app/
RUN cargo build --release --locked --bin api --bin worker

FROM alpine:3.20 AS prod
RUN apk add --no-cache ca-certificates tzdata \
    && addgroup -S rtpro && adduser -S rtpro -G rtpro
USER rtpro
WORKDIR /app
COPY --from=builder /app/target/release/api /usr/local/bin/rt-engine-api
COPY --from=builder /app/target/release/worker /usr/local/bin/rt-engine-worker
EXPOSE 8081
CMD ["rt-engine-api"]
